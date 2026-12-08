@props(['name', 'alt' => ''])

@php
    $colorImage = 'images/icons/color/'.$name.'.svg';
    // Root-relative URLs avoid broken/mixed-content icons when the app sees http behind an https proxy.
    $relative = fn (string $path): string => parse_url(asset($path), PHP_URL_PATH);
@endphp

@if (file_exists(public_path($colorImage)))
    <img src="{{ $relative($colorImage) }}" alt="{{ $alt }}" @if ($alt === '') aria-hidden="true" @endif loading="{{ $attributes->get('loading', 'lazy') }}" draggable="false"
         {{ $attributes->except('loading')->merge(['class' => 'inline-block shrink-0 object-contain align-middle']) }}>
@else
    @php($url = $relative('images/icons/'.$name.'.svg'))
    <span aria-hidden="true" {{ $attributes->merge(['class' => 'inline-block shrink-0 bg-current align-middle']) }}
          style="-webkit-mask: url('{{ $url }}') center / contain no-repeat; mask: url('{{ $url }}') center / contain no-repeat;"></span>
@endif
