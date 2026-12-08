@props(['name', 'alt' => ''])

@php
    $colorImage = 'images/icons/color/'.$name.'.svg';
@endphp

@if (file_exists(public_path($colorImage)))
    <img src="{{ asset($colorImage) }}" alt="{{ $alt }}" @if ($alt === '') aria-hidden="true" @endif loading="lazy" draggable="false"
         {{ $attributes->merge(['class' => 'inline-block shrink-0 object-contain align-middle']) }}>
@else
    @php($url = asset('images/icons/'.$name.'.svg'))
    <span aria-hidden="true" {{ $attributes->merge(['class' => 'inline-block shrink-0 bg-current align-middle']) }}
          style="-webkit-mask: url('{{ $url }}') center / contain no-repeat; mask: url('{{ $url }}') center / contain no-repeat;"></span>
@endif
