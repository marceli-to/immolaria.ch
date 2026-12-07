{{-- Über uns: who values the property, the key facts, and the portrait of Fabrizio Bresciani. --}}
<x-layouts.app page="ueber-uns" title="Über uns – Immolaria" description="Immobilienbewertung mit Weitsicht und Erfahrung: Fabrizio Bresciani, Immobilienbewerter mit eidg. Fachausweis, über 15 Jahre Erfahrung in der Bewertung.">
	<x-slot:background>
		<div class="bg-light absolute inset-0"></div>
	</x-slot:background>

	<x-page-text>
		<x-slot:title>Immobilienbewertung mit<br class="max-md:hidden"> Weitsicht und Erfahrung.</x-slot:title>

		<div class="flex flex-col gap-16 lg:pt-20">
			<p class="text-lead">Fundierte Marktkenntnis, persönliche Beratung und nachvollziehbare Gutachten.</p>
			<p class="max-w-524">
				Eine solide Immobilienbewertung erfordert Fachwissen und Gespür für den lokalen Markt. Als unabhängiger Partner
				begleiten wir Sie persönlich – mit klaren Analysen und praxiserprobten Schätzungen.
			</p>
		</div>

		<dl class="border-b border-glacier">
			@foreach (config('immolaria.facts') as $fact)
				<div class="flex flex-col gap-4 border-t border-glacier py-12 md:flex-row md:gap-20">
					<dt class="font-bold md:w-1/3 md:shrink-0">{{ $fact['label'] }}</dt>
					<dd class="flex flex-col gap-12">
						@foreach ($fact['text'] as $paragraph)
							<p>{!! nl2br(e($paragraph), false) !!}</p>
						@endforeach
					</dd>
				</div>
			@endforeach
		</dl>
	</x-page-text>

	<x-slot:aside class="mt-48 aspect-4/5 lg:mt-0 lg:aspect-auto">
		<x-picture name="portrait" loading="eager" alt="Fabrizio Bresciani, Inhaber der Immolaria GmbH" sizes="(min-width: 1024px) 40vw, 100vw" class="absolute inset-0" img-class="size-full object-cover object-top" />
		<div class="veil-top absolute inset-x-0 top-0 h-152 max-lg:hidden"></div>
		<p class="absolute bottom-36 left-20 font-bold text-white">Fabrizio Bresciani</p>
	</x-slot:aside>
</x-layouts.app>
