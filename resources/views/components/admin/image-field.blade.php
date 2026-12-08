@props([
    'name',
    'label',
    'current' => null,
    'hint' => 'JPG, PNG, atau WEBP. Maks 2 MB.',
    'previewSize' => 'h-24 w-24',
    'cropRatio' => null,
    'cropRatioLabel' => null,
    'cropMaxWidth' => 1600,
    'cropMaxHeight' => 1600,
])

@php($croppable = $cropRatio !== null)

<div x-data="imageField({ croppable: @js($croppable), ratio: @js($croppable ? (float) $cropRatio : null), maxWidth: @js((int) $cropMaxWidth), maxHeight: @js((int) $cropMaxHeight), name: @js($name) })">
    <label for="{{ $name }}" class="block text-sm font-medium text-slate-700 dark:text-slate-300">{{ $label }}</label>
    <div class="mt-2 flex flex-wrap items-start gap-4">
        @if ($current)
            <div class="text-center">
                <img src="{{ $current }}" alt="Gambar saat ini" class="{{ $previewSize }} rounded-lg border border-slate-200 object-cover dark:border-slate-700">
                <span class="mt-1 block text-xs text-slate-500">Saat ini</span>
            </div>
        @endif
        <template x-if="preview">
            <div class="text-center">
                <img :src="preview" alt="Pratinjau" class="{{ $previewSize }} rounded-lg border-2 border-indigo-500 object-cover">
                <span class="mt-1 block text-xs text-indigo-600" x-text="wasCropped ? 'Baru (sudah di-crop)' : 'Baru'"></span>
            </div>
        </template>
    </div>

    <input x-ref="input" id="{{ $name }}" name="{{ $name }}" type="file" accept="image/png,image/jpeg,image/webp" @change="pick($event)"
           class="mt-2 block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-sm file:font-medium file:text-indigo-700 hover:file:bg-indigo-100 dark:text-slate-400 dark:file:bg-indigo-500/10 dark:file:text-indigo-300">

    @if ($croppable)
        <div class="mt-2 flex flex-wrap gap-2">
            <button type="button" x-show="preview" x-cloak @click="open(sourceUrl)"
                    class="rounded-lg border border-indigo-200 px-3 py-1.5 text-xs font-semibold text-indigo-700 hover:bg-indigo-50 dark:border-indigo-500/30 dark:text-indigo-300 dark:hover:bg-indigo-500/10">Atur ulang crop</button>
            @if ($current)
                <button type="button" @click="open(@js($current))"
                        class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">Crop gambar saat ini</button>
            @endif
        </div>
    @endif

    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
        {{ $hint }}
        @if ($croppable)
            Setelah memilih gambar, jendela crop akan terbuka{{ $cropRatioLabel ? ' (rasio '.$cropRatioLabel.')' : '' }}.
        @endif
    </p>
    {{ $slot }}
    @error($name)
        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
    @enderror

    @if ($croppable)
        <div x-show="cropping" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 p-4 backdrop-blur-sm"
             @keydown.escape.window="cropping && cancel()" role="dialog" aria-modal="true">
            <div class="flex max-h-full w-full max-w-4xl flex-col rounded-2xl bg-white p-5 shadow-2xl dark:bg-slate-900">
                <div class="flex items-center justify-between gap-4">
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Crop {{ $label }}</h3>
                    @if ($cropRatioLabel)
                        <span class="rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-semibold text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-300">Rasio {{ $cropRatioLabel }}</span>
                    @endif
                </div>
                <p class="mt-1 text-xs text-slate-500">Geser dan ubah ukuran kotak untuk memilih area. Gunakan scroll mouse atau tombol di bawah untuk zoom.</p>

                <div class="mt-4 h-[55vh] min-h-64 overflow-hidden rounded-xl bg-slate-100 dark:bg-slate-800">
                    <img x-ref="cropImage" alt="Gambar untuk di-crop" class="block max-w-full">
                </div>

                <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap gap-1.5">
                        @foreach ([['zoom(0.1)', 'Zoom +'], ['zoom(-0.1)', 'Zoom −'], ['rotate(-90)', 'Putar ↺'], ['rotate(90)', 'Putar ↻'], ['reset()', 'Reset']] as [$action, $text])
                            <button type="button" @click="{{ $action }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">{{ $text }}</button>
                        @endforeach
                    </div>
                    <div class="flex gap-2">
                        <button type="button" @click="cancel()" class="rounded-lg px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">Batal</button>
                        <button type="button" @click="apply()" :disabled="!ready" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 disabled:opacity-50">Gunakan hasil crop</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@once
    @push('head')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.css">
    @endpush
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.js"></script>
        <script>
            document.addEventListener('alpine:init', () => {
                Alpine.data('imageField', (config) => ({
                    preview: null,
                    sourceUrl: null,
                    cropping: false,
                    ready: false,
                    wasCropped: false,
                    croppedFile: null,
                    cropper: null,
                    baseName: config.name,

                    pick(event) {
                        const file = event.target.files[0];
                        if (!file) {
                            this.preview = null;
                            return;
                        }
                        if (!config.croppable) {
                            this.preview = URL.createObjectURL(file);
                            return;
                        }
                        this.baseName = file.name.replace(/\.[^.]+$/, '') || config.name;
                        this.open(URL.createObjectURL(file));
                    },

                    open(src) {
                        this.sourceUrl = src;
                        this.cropping = true;
                        this.ready = false;
                        this.$nextTick(() => {
                            const image = this.$refs.cropImage;
                            this.destroyCropper();
                            image.onload = () => {
                                this.cropper = new Cropper(image, {
                                    aspectRatio: config.ratio || NaN,
                                    viewMode: 1,
                                    autoCropArea: 0.9,
                                    background: false,
                                    responsive: true,
                                    ready: () => { this.ready = true; },
                                });
                            };
                            image.src = src;
                        });
                    },

                    zoom(ratio) { this.cropper?.zoom(ratio); },
                    rotate(degree) { this.cropper?.rotate(degree); },
                    reset() { this.cropper?.reset(); },

                    apply() {
                        if (!this.cropper) {
                            return;
                        }
                        const canvas = this.cropper.getCroppedCanvas({
                            maxWidth: config.maxWidth,
                            maxHeight: config.maxHeight,
                            fillColor: '#ffffff',
                            imageSmoothingEnabled: true,
                            imageSmoothingQuality: 'high',
                        });
                        canvas.toBlob((blob) => {
                            this.croppedFile = new File([blob], this.baseName + '-crop.jpg', { type: 'image/jpeg' });
                            this.setInputFile(this.croppedFile);
                            this.preview = URL.createObjectURL(blob);
                            this.wasCropped = true;
                            this.close();
                        }, 'image/jpeg', 0.9);
                    },

                    cancel() {
                        // Keep the last confirmed crop (if any); never submit an uncropped pick by accident.
                        this.setInputFile(this.croppedFile);
                        if (!this.croppedFile) {
                            this.preview = null;
                        }
                        this.close();
                    },

                    setInputFile(file) {
                        const transfer = new DataTransfer();
                        if (file) {
                            transfer.items.add(file);
                        }
                        this.$refs.input.files = transfer.files;
                    },

                    close() {
                        this.cropping = false;
                        this.destroyCropper();
                    },

                    destroyCropper() {
                        if (this.cropper) {
                            this.cropper.destroy();
                            this.cropper = null;
                        }
                        this.ready = false;
                    },
                }));
            });
        </script>
    @endpush
@endonce
