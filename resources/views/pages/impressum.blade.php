@php
	$company = config('immolaria.company');
@endphp

<x-legal-page title="Impressum" description="Impressum der Immolaria GmbH, Erlenstrasse 11, 8335 Hittnau: Handelsregister, Haftungsausschluss und Urheberrechte.">
	<x-legal-section title="Verantwortlich für den Inhalt">
		<p>
			{{ $company['name'] }}<br>
			{{ $company['street'] }}<br>
			{{ $company['zip'] }} {{ $company['city'] }}<br>
			Schweiz<br>
			<a href="mailto:{{ $company['email'] }}">{{ $company['email'] }}</a>
		</p>
		<p>Vertreten durch {{ $company['owner'] }}.</p>
	</x-legal-section>

	<x-legal-section title="Handelsregister">
		<p>
			Eingetragen im Handelsregister des Kantons Zürich.<br>
			Unternehmens-Identifikationsnummer (UID): {{ $company['uid'] ?? 'folgt' }}
		</p>
	</x-legal-section>

	<x-legal-section title="Haftungsausschluss">
		<p>
			Wir prüfen die Inhalte dieser Website sorgfältig. Für die Richtigkeit, Genauigkeit, Aktualität, Zuverlässigkeit und Vollständigkeit der Informationen übernehmen wir dennoch keine Gewähr. Haftungsansprüche wegen Schäden materieller oder immaterieller Art, die aus dem Zugriff auf die veröffentlichten Informationen, durch deren Nutzung oder Nichtnutzung, durch Missbrauch der Verbindung oder durch technische Störungen entstanden sind, werden ausgeschlossen.
		</p>
		<p>
			Verweise und Links auf Websites Dritter liegen ausserhalb unseres Verantwortungsbereichs. Für deren Inhalte sind ausschliesslich die jeweiligen Betreiberinnen und Betreiber verantwortlich; der Zugriff und die Nutzung solcher Websites erfolgen auf eigene Gefahr.
		</p>
	</x-legal-section>

	<x-legal-section title="Urheberrechte">
		<p>
			Die Urheber- und alle anderen Rechte an Inhalten, Bildern, Fotos, Grafiken oder anderen Dateien auf dieser Website gehören ausschliesslich der {{ $company['name'] }} oder den speziell genannten Rechteinhabern. Für die Reproduktion jeglicher Elemente ist die schriftliche Zustimmung der Urheberrechtsträger im Voraus einzuholen.
		</p>
		<p>
			Gestaltung: <a href="https://stoz.ch" target="_blank" rel="noopener">stoz</a><br>
			Programmierung: <a href="https://marceli.to" target="_blank" rel="noopener">marceli.to</a>
		</p>
	</x-legal-section>
</x-legal-page>
