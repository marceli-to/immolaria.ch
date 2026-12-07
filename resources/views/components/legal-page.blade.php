{{-- The frame of Impressum and Datenschutz: a light page with the title and the text in one column. --}}
@props(['title', 'description'])

<x-layouts.app :title="$title.' – Immolaria'" :description="$description">
	<x-slot:background>
		<div class="bg-light absolute inset-0"></div>
	</x-slot:background>

	<x-page-text gap="gap-40">
		<x-slot:title>{{ $title }}</x-slot:title>

		<div class="flex max-w-640 flex-col gap-32 border-t border-glacier pt-32">
			{{ $slot }}
		</div>
	</x-page-text>
</x-layouts.app>
