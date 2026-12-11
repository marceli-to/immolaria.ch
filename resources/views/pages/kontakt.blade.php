{{--
	Kontakt: address and the enquiry form. On wide screens the page lies on the photo of the house
	with the pool, sharp in the keyhole; on small ones that photo comes below the form.
--}}
@php
	$company = config('immolaria.company');
	$scene = [
		'photo' => 'kontakt',
		'alt' => '',
		'blur' => 10,
		'line' => ['schluesselloch-linie-klein', 866, 325, 589, 575],
		'window' => ['fenster-kontakt-aussen', 866, 325, 589, 575],
		'inner' => ['fenster-kontakt-innen', 866, 325, 589, 575, 4],
	];
@endphp

<x-layouts.app page="kontakt" footer-tone="light-lg" title="Kontakt – Immolaria" description="Offerte anfragen oder Termin vereinbaren: Immolaria GmbH, Erlenstrasse 11, 8335 Hittnau, 044 515 20 25, fb@immolaria.ch.">
	<x-slot:background>
		<div class="bg-light absolute inset-0 lg:hidden"></div>
		<x-keyhole-scene class="max-lg:hidden lg:[--u:min(100svh/900,100cqw/1440)] lg:[--shift:calc(100svh_-_900*var(--u))]" stage eager :photo="$scene['photo']" :blur="$scene['blur']" :line="$scene['line']" :window="$scene['window']" :inner="$scene['inner']" focus="object-right">
			<div class="absolute inset-0 bg-linear-to-b from-white/80 to-white/0 mix-blend-overlay"></div>
			<div class="absolute inset-x-0 top-0 h-286 bg-linear-to-b from-white to-white/0 mix-blend-soft-light"></div>
		</x-keyhole-scene>
	</x-slot:background>

	{{--
		The scene stays in view while the form scrolls (stage). The keyhole scales with the screen height,
		but the 1440 frame never gets wider than the screen (in a tall window it shrinks and sits at the
		bottom of the screen), so it keeps to the right 2/5.
	--}}
	<x-page-text gap="gap-32 lg:gap-40" width="lg:w-3/5">
		<x-slot:title>Wir freuen uns<br class="max-md:hidden"> auf Ihre Anfrage.</x-slot:title>

		<div class="flex flex-col gap-40 2xl:flex-row 2xl:gap-20">
			<div class="flex flex-col gap-20 2xl:w-252 2xl:shrink-0">
				<address class="not-italic">
					<strong>{{ $company['name'] }}</strong><br>
					{{ $company['street'] }}<br>
					{{ $company['zip'] }} {{ $company['city'] }}
				</address>
				<p>
					<a href="tel:+41{{ str_replace(' ', '', substr($company['phone'], 1)) }}" class="hover:underline">{{ $company['phone'] }}</a><br>
					<a href="mailto:{{ $company['email'] }}" class="hover:underline">{{ $company['email'] }}</a>
				</p>
				<x-button href="https://wa.me/{{ $company['whatsapp'] }}" target="_blank" rel="noopener">WhatsApp</x-button>
			</div>

			@include('pages.kontakt-form')
		</div>
	</x-page-text>

	<x-slot:aside class="mt-48 aspect-16/10 overflow-hidden [--u:calc(100cqw/1120)] lg:hidden">
		<x-keyhole-scene :photo="$scene['photo']" :blur="$scene['blur']" :line="$scene['line']" :window="$scene['window']" :inner="$scene['inner']" :bottom="60" focus="object-[80%_50%]">
			<div class="absolute inset-0 bg-linear-to-b from-white/80 to-white/0 mix-blend-overlay"></div>
		</x-keyhole-scene>
	</x-slot:aside>
</x-layouts.app>
