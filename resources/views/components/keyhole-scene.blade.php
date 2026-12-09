{{--
	A photo seen through the keyhole, as on Home and Kontakt: the photo is blurred everywhere except
	inside the keyhole window, and the white keyhole outline sits on it. Built from the original
	photo (not the flattened export), so it can be cropped for any screen.

	photo:  name in resources/images/images.json
	focus:  the photo's object-position classes
	blur:   blur radius in px (Figma's glass effect)
	line:   [svg, x, y, w, h] of the outline in the 1440 × 900 frame
	window: [svg, x, y, w, h] of the window the blur leaves out
	inner:  [svg, x, y, w, h, blur], optional: a part of the window that is frosted after all, with a
	        blur of its own (Kontakt: the inside of the keyhole, lighter than around it)
	bottom: on small screens, the outline's bottom edge this many design pixels above the bottom of
	        the page (null: placed as on wide screens)
	anchor: [name, gap, scale]: on small screens, the scene follows the element with that anchor-name
	        (see keyhole-anchored in app.css), where anchor positioning is supported; bottom is the
	        fallback. The outline's bottom edge sits gap (a length) above the anchor's top edge. The
	        photo shows at scale times its size in the 1440 × 900 frame, grown around the centre of the
	        window, so the window shows about what it shows on wide screens; the box it fills fades out
	        at the top and bottom into the same photo, blurred, behind the whole page.
	stage:  the scene stays in view while the page scrolls (sticky, one screen high), with the photo
	        laid on the frame itself (keyhole-framed) and filling the rest of the screen behind it, so
	        the keyhole shows the crop of the design however long the page is (Kontakt). Set --u and
	        --shift for a frame that fits the screen (100svh), not the page.
	framed: from 1024px, the photo laid on the frame (keyhole-framed) with the photo behind it, as with
	        stage but without the sticky stage (Home: the page is one screen high)
	preload: preload the photo (the largest paint on load; the browser would only find it late)
	The slot holds the overlays drawn above the photo and below the blur.
--}}
@props([
	'photo',
	'alt' => '',
	'focus' => 'object-center',
	'blur' => 15,
	'line',
	'window',
	'inner' => null,
	'bottom' => null,
	'anchor' => null,
	'eager' => false,
	'preload' => false,
	'stage' => false,
	'framed' => false,
])

@php
	[$lineSvg, $lx, $ly, $lw, $lh] = $line;
	[$windowSvg, $wx, $wy, $ww, $wh] = $window;

	// The outline's stroke is 1px at every size (non-scaling), centred on the outline; its SVG has
	// a margin of 2 design pixels around the artwork so the stroke isn't clipped at the edges.
	$pad = 2;
	$lineVars = '--x: '.($lx - $pad).'; --y: '.($ly - $pad).'; --w: '.($lw + 2 * $pad).'; --h: '.($lh + 2 * $pad).';';
	$windowVars = "--x: {$wx}; --y: {$wy}; --w: {$ww}; --h: {$wh}; --blur: {$blur}px; --window: url('".asset("images/svg/{$windowSvg}.svg")."');";

	$innerVars = null;
	if ($inner !== null) {
		[$innerSvg, $ix, $iy, $iw, $ih, $innerBlur] = $inner;
		$innerVars = "--x: {$ix}; --y: {$iy}; --w: {$iw}; --h: {$ih}; --blur: {$innerBlur}px; --window: url('".asset("images/svg/{$innerSvg}.svg")."');";
	}

	// Anchored from the bottom on small screens: the window keeps its place inside the outline.
	if ($bottom !== null) {
		$lineVars .= ' --b: '.($bottom - $pad).';';
		$windowVars .= ' --b: '.($bottom + ($ly + $lh) - ($wy + $wh)).';';
		if ($inner !== null) {
			$innerVars .= ' --b: '.($bottom + ($ly + $lh) - ($iy + $ih)).';';
		}
	}

	// Anchored: the box is the scaled photo ([px, py, pw, ph] in frame pixels); the frame's origin
	// sits --dy down the box. It fades in above the outline and out below it.
	$anchorVars = null;
	$photoVars = null;
	if ($anchor !== null) {
		[$anchorName, $gap, $scale] = $anchor;
		[$cx, $cy] = [$wx + $ww / 2, $wy + $wh / 2];
		[$px, $py, $pw, $ph] = [round($cx - $cx * $scale), round($cy - $cy * $scale), round(1440 * $scale), round(900 * $scale)];
		$anchorVars = "--anchor: {$anchorName}; --anchor-gap: {$gap}; --above: ".($ly + $lh - $py)."; --span: {$ph}; --anchor-dy: ".(-$py).'; --fade-in: '.($ly - $py).'; --fade-out: '.($ly + $lh - $py).';';
		$photoVars = "--x: {$px}; --y: {$py}; --w: {$pw}; --h: {$ph};";
	}
@endphp

@if ($anchor !== null)
	{{-- Behind the anchored box on small screens: the photo across the whole page, blurred. --}}
	<div class="absolute inset-0 lg:hidden">
		<x-picture :name="$photo" :loading="$eager ? 'eager' : 'lazy'" sizes="100vw" class="absolute inset-0" img-class="size-full object-cover {{ $focus }}" />
		<div class="absolute inset-0" style="backdrop-filter: blur({{ $blur }}px)"></div>
	</div>
@endif

<div {{ $attributes->class(['absolute inset-0', 'keyhole-anchored' => $anchor !== null]) }} @if ($anchorVars) style="{{ $anchorVars }}" @endif>
	@if ($stage)
		<div class="sticky top-0 h-svh overflow-hidden">
		{{-- Behind the frame, where the screen is wider or taller than it: the same file (same sizes). --}}
		<x-picture :name="$photo" :loading="$eager ? 'eager' : 'lazy'" sizes="100vw" class="absolute inset-0" img-class="size-full object-cover object-right-bottom" />
	@elseif ($framed)
		<x-picture :name="$photo" :loading="$eager ? 'eager' : 'lazy'" sizes="100vw" class="absolute inset-0 max-lg:hidden" img-class="size-full object-cover object-right-bottom" />
	@endif
	<x-picture
		:name="$photo"
		:alt="$alt"
		:loading="$eager ? 'eager' : 'lazy'"
		:preload="$preload"
		:sizes="$anchor !== null ? '(width < 64rem) '.round($pw / 7).'vw, 100vw' : '100vw'"
		@class(['absolute inset-0' => ! $stage, 'keyhole-framed' => $stage, 'lg:keyhole-framed' => $framed, 'keyhole-photo' => $anchor !== null])
		:style="$photoVars"
		img-class="size-full object-cover {{ $stage ? '' : $focus }}"
	/>

	{{ $slot }}

	<div @class(['keyhole-blur', 'max-lg:keyhole-blur-from-bottom' => $bottom !== null]) style="{{ $windowVars }}"></div>
	@if ($inner !== null)
		<div @class(['keyhole-frost', 'max-lg:keyhole-frost-from-bottom' => $bottom !== null]) style="{{ $innerVars }}"></div>
	@endif
	<img
		src="{{ asset("images/svg/{$lineSvg}.svg") }}"
		alt=""
		width="{{ $lw + 2 * $pad }}"
		height="{{ $lh + 2 * $pad }}"
		@class(['keyhole-place', 'max-lg:keyhole-from-bottom' => $bottom !== null])
		style="{{ $lineVars }}"
	>
	@if ($stage)
		</div>
	@endif
</div>
