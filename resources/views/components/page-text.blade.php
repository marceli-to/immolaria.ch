{{--
	The text column of the light pages: the title 180px from the top (on wide screens) and the
	content below it, 800px at most and left of the photo column (the right two fifths). The title is a slot.
--}}
@props(['gap' => 'gap-32', 'width' => 'lg:w-3/5'])

<div {{ $attributes->class(['container-site flex flex-col pt-48 lg:pt-84 *:max-w-800', $width, $gap]) }}>
	<h1 class="heading-page">{{ $title }}</h1>
	{{ $slot }}
</div>
