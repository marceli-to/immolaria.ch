{{--
	Ratgeber: four occasions for a valuation. Each is its own address (/ratgeber/{slug}), so the tabs are
	links and work without JavaScript; on wide screens the photo slides to the next (app.css). The links
	land on #anlass, so a phone stays at the tabs; on wide screens the scroll margin keeps the page still.
	Title, lead and text are spaced as on Über uns. Below the text: the Grundstückgewinnsteuer calculator.
	$current: the slug of the occasion shown.
--}}
@php
	$occasions = config('immolaria.occasions');
	$occasion = $occasions[$current];

	// The photo fills a tall column, so a landscape photo shows wider than the column: tell the browser.
	$image = json_decode(file_get_contents(resource_path('images/images.json')), true)[$occasion['photo']];
	$ratio = $image['width'] / $image['height'];
	$sizes = '(min-width: 1024px) max(40vw, '.round($ratio * 100).'svh), '.round(max(1, $ratio * 1.25) * 100).'vw';
@endphp

<x-layouts.app page="ratgeber" :title="($current === array_key_first($occasions) ? '' : $occasion['label'].' – ').'Ratgeber – Immolaria'" description="Neutral und verlässlich bewerten – in jeder Lebenssituation: Kauf und Verkauf, Erbteilung und Schenkung, Scheidung und Trennung, Banken und Ämter.">
	<x-slot:background>
		<div class="bg-light absolute inset-0"></div>
	</x-slot:background>

	<x-page-text>
		<x-slot:title>Die solide Grundlage<br class="max-md:hidden"> für fundierte<br class="max-md:hidden"> Immobilienentscheidungen.</x-slot:title>

		<p class="text-lead lg:pt-20">Neutral und verlässlich bewerten – in jeder Lebenssituation.</p>

		{{-- Stacked where the four don't fit in a row; on wide screens they wrap only below 1440. --}}
		<nav id="anlass" aria-label="Anlässe" class="scroll-mt-20 lg:scroll-mt-[100svh]">
			<ul class="flex flex-col items-start gap-8 md:flex-row md:flex-wrap md:gap-12 2xl:flex-nowrap">
				@foreach ($occasions as $slug => $item)
					<li>
						<a
							href="{{ $loop->first ? route('ratgeber') : route('ratgeber', $slug) }}#anlass"
							@if ($slug === $current) aria-current="page" @endif
							class="flex h-36 items-center rounded-full border border-midnight/45 px-16 whitespace-nowrap transition-colors duration-200 not-aria-[current=page]:hover:border-glacier/50 not-aria-[current=page]:hover:bg-glacier/50 aria-[current=page]:border-midnight aria-[current=page]:bg-midnight aria-[current=page]:text-white"
						>{{ $item['label'] }}</a>
					</li>
				@endforeach
			</ul>
		</nav>

		{{-- In a box of its own: the column caps its children at 800, which beat the 524 of the text. --}}
		<div>
			<p class="occasion-text max-w-524">{{ $occasion['text'] }}</p>
		</div>

		<x-button :href="config('immolaria.ggst_calculator')" target="_blank" rel="noopener" variant="glacier">GGST-Rechner</x-button>
	</x-page-text>

	<x-slot:aside class="mt-48 aspect-4/5 overflow-hidden lg:mt-0 lg:aspect-auto">
		<x-picture :name="$occasion['photo']" loading="eager" :alt="$occasion['alt']" :sizes="$sizes" class="occasion-photo absolute inset-0" :img-class="'size-full object-cover '.$occasion['focus']" />
		<div class="veil-top absolute inset-x-0 top-0 h-152 max-lg:hidden"></div>
	</x-slot:aside>
</x-layouts.app>
