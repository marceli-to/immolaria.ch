{{--
	A photo seen through the keyhole, as on Home and Kontakt: the photo is blurred everywhere except
	inside the keyhole window, and the white keyhole outline sits on it. Built from the original
	photo (not the flattened export), so it can be cropped for any screen.

	photo:  name in resources/images/images.json
	focus:  the photo's object-position classes
	blur:   blur radius in px (Figma's glass effect)
	line:   [svg, x, y, w, h] of the outline in the 1440 × 900 frame
	window: [svg, x, y, w, h] of the sharp window
	bottom: on small screens, the outline's bottom edge this many design pixels above the bottom of
	        the page (null: placed as on wide screens)
	anchor: [name, above, below, gap]: on small screens, the scene follows the element with that
	        anchor-name (see keyhole-anchored in app.css), where anchor positioning is supported; bottom
	        is the fallback. The photo box reaches above / below design pixels above / below the
	        anchor's top edge, the outline's bottom edge gap design pixels above it.
	The slot holds the overlays drawn above the photo and below the blur.
--}}
@props([
	'photo',
	'alt' => '',
	'focus' => 'object-center',
	'blur' => 15,
	'line',
	'window',
	'bottom' => null,
	'anchor' => null,
	'eager' => false,
])

@php
	[$lineSvg, $lx, $ly, $lw, $lh] = $line;
	[$windowSvg, $wx, $wy, $ww, $wh] = $window;

	// The outline's stroke is 1px at every size (non-scaling), centred on the outline; its SVG has
	// a margin of 2 design pixels around the artwork so the stroke isn't clipped at the edges.
	$pad = 2;
	$lineVars = '--x: '.($lx - $pad).'; --y: '.($ly - $pad).'; --w: '.($lw + 2 * $pad).'; --h: '.($lh + 2 * $pad).';';
	$windowVars = "--x: {$wx}; --y: {$wy}; --w: {$ww}; --h: {$wh}; --blur: {$blur}px; --window: url('".asset("images/svg/{$windowSvg}.svg")."');";

	// Anchored from the bottom on small screens: the window keeps its place inside the outline.
	if ($bottom !== null) {
		$lineVars .= ' --b: '.($bottom - $pad).';';
		$windowVars .= ' --b: '.($bottom + ($ly + $lh) - ($wy + $wh)).';';
	}

	// Anchored: the artwork moves by --dy, so the outline's bottom edge lands gap above the anchor.
	$anchorVars = null;
	if ($anchor !== null) {
		[$anchorName, $above, $below, $gap] = $anchor;
		$anchorVars = "--anchor: {$anchorName}; --above: {$above}; --span: ".($above + $below).'; --anchor-dy: '.($above - $gap - $lh - $ly).';';
	}
@endphp

<div {{ $attributes->class(['absolute inset-0', 'keyhole-anchored' => $anchor !== null]) }} @if ($anchorVars) style="{{ $anchorVars }}" @endif>
	<x-picture :name="$photo" :alt="$alt" :loading="$eager ? 'eager' : 'lazy'" sizes="100vw" class="absolute inset-0" img-class="size-full object-cover {{ $focus }}" />

	{{ $slot }}

	<div @class(['keyhole-blur', 'max-lg:keyhole-blur-from-bottom' => $bottom !== null]) style="{{ $windowVars }}"></div>
	<img
		src="{{ asset("images/svg/{$lineSvg}.svg") }}"
		alt=""
		width="{{ $lw + 2 * $pad }}"
		height="{{ $lh + 2 * $pad }}"
		@class(['keyhole-place', 'max-lg:keyhole-from-bottom' => $bottom !== null])
		style="{{ $lineVars }}"
	>
</div>
