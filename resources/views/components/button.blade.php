{{--
	The pill button of the design: a link when it has an href, a <button> otherwise.
	light: white outline, on a photo · dark: Midnight outline, on the light pages.
	Hover (Figma): Glacier at 50 % with dark text.
--}}
@props([
	'href' => null,
	'variant' => 'dark',
	'type' => 'button',
])

@php
	$classes = Arr::toCssClasses([
		'inline-flex h-36 cursor-pointer items-center justify-center self-start rounded-full border px-24 transition-colors duration-200 hover:border-glacier/50 hover:bg-glacier/50 hover:text-midnight disabled:cursor-wait disabled:opacity-70',
		'border-white text-white focus-visible:outline-white' => $variant === 'light',
		'border-midnight text-midnight' => $variant === 'dark',
	]);
@endphp

@if ($href)
	<a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
	<button type="{{ $type }}" {{ $attributes->class($classes) }}>{{ $slot }}</button>
@endif
