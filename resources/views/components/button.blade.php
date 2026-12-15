{{--
	The pill button of the design: a link when it has an href, a <button> otherwise.
	light: white outline, on a photo · dark: Midnight outline, on the light pages ·
	solid: filled Midnight with white text, where an outline gets lost on a busy background (the
	contact form's submit button over the photo) · glacier: filled Glacier, for a link that leaves the site.
	Hover (Figma): Glacier at 50 % with dark text; solid lightens a little instead; glacier turns Midnight.
	size 'sm': a pill as high as a line of the footer (22px), in its type size.
--}}
@props([
	'href' => null,
	'variant' => 'dark',
	'type' => 'button',
	'size' => 'md',
])

@php
	$classes = Arr::toCssClasses([
		'inline-flex cursor-pointer items-center justify-center self-start rounded-full border transition-colors duration-200 disabled:cursor-wait disabled:opacity-70',
		'h-36 px-24' => $size === 'md',
		'h-22 px-10' => $size === 'sm',
		'hover:border-glacier/50 hover:bg-glacier/50 hover:text-midnight' => in_array($variant, ['light', 'dark']),
		'border-white text-white focus-visible:outline-white' => $variant === 'light',
		'border-midnight text-midnight' => $variant === 'dark',
		'border-glacier bg-glacier text-midnight hover:border-midnight hover:bg-midnight hover:text-white' => $variant === 'glacier',
		'border-0 bg-midnight text-white hover:bg-midnight/80 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-midnight' => $variant === 'solid',
	]);
@endphp

@if ($href)
	<a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
	<button type="{{ $type }}" {{ $attributes->class($classes) }}>{{ $slot }}</button>
@endif
