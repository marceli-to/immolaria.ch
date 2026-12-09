{{--
	A photo from resources/images/images.json as AVIF, WebP and JPEG, at every width
	scripts/images.mjs rendered. Pass `sizes` for how wide it shows on the page.
	preload: push a <link rel="preload"> for it into the head, with the same srcset and sizes, so the
	browser fetches the very file the <picture> picks (only for the largest paint above the fold).
--}}
@props([
	'name',
	'alt' => '',
	'sizes' => '100vw',
	'loading' => 'lazy',
	'imgClass' => '',
	'preload' => false,
])

@php
	$image = json_decode(file_get_contents(resource_path('images/images.json')), true)[$name];
	$widths = array_filter($image['widths'], fn (int $width) => $width <= $image['width']);
	$srcset = fn (string $extension) => collect($widths)
		->map(fn (int $width) => asset("images/{$name}-{$width}.{$extension}")." {$width}w")
		->implode(', ');
@endphp

@if ($preload)
	@push('head')
		<link rel="preload" as="image" type="image/avif" imagesrcset="{{ $srcset('avif') }}" imagesizes="{{ $sizes }}" fetchpriority="high">
	@endpush
@endif

<picture {{ $attributes }}>
	<source type="image/avif" srcset="{{ $srcset('avif') }}" sizes="{{ $sizes }}">
	<source type="image/webp" srcset="{{ $srcset('webp') }}" sizes="{{ $sizes }}">
	<img
		src="{{ asset("images/{$name}-".max($widths).'.jpg') }}"
		srcset="{{ $srcset('jpg') }}"
		sizes="{{ $sizes }}"
		width="{{ $image['width'] }}"
		height="{{ $image['height'] }}"
		alt="{{ $alt }}"
		loading="{{ $loading }}"
		decoding="async"
		@if ($loading === 'eager') fetchpriority="high" @endif
		class="{{ $imgClass }}"
	>
</picture>
