{{-- Leistungen: «Kosten und Unterlagen», the price list, the hourly rate and the documents needed. --}}
<x-layouts.app page="leistungen" title="Kosten und Unterlagen – Immolaria" description="Richtpreise für Immobilienbewertungen mit Besichtigung und Gutachten: Einfamilienhaus, Eigentumswohnung, Bauland, Mehrfamilienhaus, Gewerbe. Und welche Unterlagen wir brauchen.">
	<x-slot:background>
		<div class="bg-light absolute inset-0"></div>
		{{-- The glass keyhole, only where it has room beside the text. --}}
		<img src="{{ asset('images/svg/schluesselloch-glas.svg') }}" alt="" width="589" height="581" class="keyhole-place max-lg:hidden" style="--x: 866; --y: 319; --w: 589; --h: 581;">
	</x-slot:background>

	<x-page-text>
		<x-slot:title>Kosten und Unterlagen</x-slot:title>

		<p class="max-w-524">
			Nach der Besichtigung vor Ort analysieren wir Lage, Zustand und Marktumfeld und halten das Ergebnis in einem
			nachvollziehbaren Gutachten fest. Auf Wunsch erstellen wir Ihnen gerne vorab eine verbindliche Offerte anhand eines Grundbuchauszugs.
		</p>

		<div class="flex flex-col gap-8">
			<dl class="border-b border-glacier">
				@foreach (config('immolaria.prices') as $row)
					<div class="grid grid-cols-[1fr_auto] gap-x-24 border-t border-glacier py-12 md:flex md:items-center">
						<dt class="font-bold md:w-2/5 md:shrink-0">{{ $row['type'] }}</dt>
						<dd class="col-start-1 opacity-80 md:flex-1">{{ $row['note'] }}</dd>
						<dd class="col-start-2 row-start-1 text-right font-bold whitespace-nowrap">{{ $row['price'] }}</dd>
					</div>
				@endforeach
			</dl>
			<p class="text-xs italic opacity-80">{{ config('immolaria.prices_note') }}</p>
		</div>

		<div class="grid gap-32 md:grid-cols-2 md:gap-40">
			<div class="flex flex-col gap-4">
				<h2 class="font-bold">Stundensatz</h2>
				<p>
					CHF 180.– pro Stunde.<br>
					Zusätzliche Wertelemente wie Wohnrecht, Baurecht, Nutzniessung etc. sind im Preis nicht inbegriffen und werden separat verrechnet.
				</p>
			</div>
			<div class="flex flex-col gap-4">
				<h2 class="font-bold">Benötigte Unterlagen</h2>
				<ul>
					@foreach (config('immolaria.documents') as $document)
						<li class="flex gap-8"><span aria-hidden="true">–</span><span>{{ $document }}</span></li>
					@endforeach
				</ul>
			</div>
		</div>
	</x-page-text>
</x-layouts.app>
