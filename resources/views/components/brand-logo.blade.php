@props(['profile' => null, 'fallback' => null])

@php
    $logoUrl = $profile?->logoUrl();
    $initials = $fallback ?? ($profile?->initials() ?: 'CV');
@endphp

@if ($logoUrl)
    <img src="{{ $logoUrl }}" alt="Logo {{ $profile->full_name }}" {{ $attributes->merge(['class' => 'shrink-0 object-cover']) }}>
@else
    <span {{ $attributes->merge(['class' => 'flex shrink-0 items-center justify-center bg-gradient-to-br from-indigo-500 to-violet-600 font-bold text-white']) }}>{{ $initials }}</span>
@endif
