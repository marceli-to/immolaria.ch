{{--
	One line at the bottom of every page, in Klein (11/22). tone: 'light' is white, on a photo (Home);
	'light-lg' is white from lg, where the page lies on a photo, and dark below (Kontakt).
--}}
@props(['tone' => 'dark'])

@php
	$company = config('immolaria.company');
@endphp

<footer {{ $attributes->class(['site-footer container-site relative z-10 pt-48 pb-36', 'text-white' => $tone === 'light', 'lg:text-white' => $tone === 'light-lg']) }}>
	<ul class="flex flex-wrap gap-x-24 text-xs">
		<li>{{ $company['name'] }}</li>
		<li><a href="tel:+41{{ str_replace(' ', '', substr($company['phone'], 1)) }}" class="hover:underline">{{ $company['phone'] }}</a></li>
		<li><x-button href="https://wa.me/{{ $company['whatsapp'] }}" target="_blank" rel="noopener" variant="glacier" size="sm">WhatsApp</x-button></li>
		<li><a href="{{ route('impressum') }}" class="hover:underline">Impressum</a></li>
		<li><a href="{{ route('datenschutz') }}" class="hover:underline">Datenschutz</a></li>
		<li><a href="https://stoz.ch" target="_blank" rel="noopener" class="hover:underline">Design by Stoz</a></li>
	</ul>
</footer>
