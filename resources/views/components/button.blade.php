{{--
	The pill button of the design: a link when it has an href, a <button> otherwise.
	light: white outline, on a photo · dark: Midnight outline, on the light pages ·
	solid: filled Midnight with white text, where an outline gets lost on a busy background (the
	contact form's submit button over the photo).
	Hover (Figma): Glacier at 50 % with dark text; solid lightens a little instead.
--}}
@props([
	'href' => null,
	'variant' => 'dark',
	'type' => 'button',
])

@php
	$classes = Arr::toCssClasses([
		'inline-flex h-36 cursor-pointer items-center justify-center self-start rounded-full border px-24 transition-colors duration-200 disabled:cursor-wait disabled:opacity-70',
		'hover:border-glacier/50 hover:bg-glacier/50 hover:text-midnight' => $variant !== 'solid',
		'border-white text-white focus-visible:outline-white' => $variant === 'light',
		'border-midnight text-midnight' => $variant === 'dark',
		'border-0 bg-midnight text-white hover:bg-midnight/80 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-midnight' => $variant === 'solid',
	]);
@endphp

@if ($href)
	<a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
	<button type="{{ $type }}" {{ $attributes->class($classes) }}>{{ $slot }}</button>
@endif
