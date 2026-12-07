{{-- Home: the headline on the blurred landscape, the house sharp in the keyhole; accreditations below. --}}
<x-layouts.app page="home" tone="light">
	<x-slot:head>
		{{-- The photo is the largest paint on load; the browser would only find it late. --}}
		<link rel="preload" as="image" imagesrcset="{{ asset('images/home-1440.avif') }} 1440w, {{ asset('images/home-2160.avif') }} 2160w" imagesizes="100vw" type="image/avif" fetchpriority="high">
	</x-slot:head>

	<x-slot:background>
		<x-keyhole-scene
			photo="home"
			eager
			focus="object-[75%_50%] lg:object-right"
			:blur="15"
			:line="['schluesselloch-linie', 733, 114, 806, 788]"
			:window="['fenster-home', 960, 312, 351, 608]"
			:bottom="460"
			:anchor="['--home-keyhole', '32px', 1.4]"
		/>
		{{-- Outside the scene: on small screens the scene is a box that follows the keyhole, not the page. --}}
		<div class="absolute inset-x-0 top-0 h-286 bg-linear-to-b from-white to-white/0 mix-blend-soft-light"></div>
	</x-slot:background>

	<div class="container-site flex flex-1 flex-col pt-64 text-white lg:justify-end lg:pt-0">
		<h1 class="heading-hero">Ihre Liegenschaft,<br> unser Fachwissen.</h1>
		<p class="text-lead mt-32 lg:mt-48">Fundierte Marktwertanalysen für jede Lebenslage.</p>
		<p class="mt-4 max-w-524">
			Unabhängige Bewertungen mit Besichtigung vor Ort – für private Eigentümer, Erben, Käufer, Banken und Behörden.
			Persönliche Beratung nach Vereinbarung, Richtpreise transparent und nachvollziehbar.
		</p>
		<x-button variant="light" :href="route('kontakt')" class="mt-20">Offerte anfragen</x-button>

		{{-- On small screens the keyhole (788 design pixels) sits in the gap above this, 32px from either side (its scene is anchored here). --}}
		<div class="mt-[calc(788*var(--u)+64px)] flex flex-col [anchor-name:--home-keyhole] gap-24 lg:mt-52 lg:flex-row lg:gap-64">
			<div class="flex flex-col gap-8">
				<p>Akkreditiert bei</p>
				<div class="flex h-32 items-center gap-20">
					<img src="{{ asset('images/svg/logo-zkb.svg') }}" alt="Zürcher Kantonalbank" width="94" height="22">
					<img src="{{ asset('images/svg/logo-tkb.svg') }}" alt="Thurgauer Kantonalbank" width="101" height="22">
				</div>
			</div>
			<div class="flex flex-col gap-8">
				<p>Mitglied bei</p>
				<div class="flex h-32 items-center">
					<img src="{{ asset('images/svg/logo-hev.svg') }}" alt="HEV Region Winterthur" width="117" height="32">
				</div>
			</div>
		</div>
	</div>
</x-layouts.app>
