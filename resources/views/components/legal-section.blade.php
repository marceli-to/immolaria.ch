@props(['title'])

<section class="flex flex-col gap-4">
	<h2 class="font-bold">{{ $title }}</h2>
	<div class="flex flex-col gap-12 [&_a]:underline [&_a]:hover:no-underline">
		{{ $slot }}
	</div>
</section>
