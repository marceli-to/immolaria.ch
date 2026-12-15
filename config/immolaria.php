<?php

/*
 * The content of immolaria.ch: company details, the navigation, prices, key facts and the Ratgeber.
 * The pages read it from here, so a price or a sentence changes in one place.
 */

return [

	'company' => [
		'name' => 'Immolaria GmbH',
		'street' => 'Erlenstrasse 11',
		'zip' => '8335',
		'city' => 'Hittnau',
		'region' => 'ZH',
		'country' => 'CH',
		'phone' => '044 515 20 25',
		// For the WhatsApp links (wa.me): international format, digits only.
		'whatsapp' => '41445152025',
		'email' => 'fb@immolaria.ch',
		'website' => 'www.immolaria.ch',
		// The UID from the commercial register, for the Impressum. TODO: from the client.
		'uid' => null,
		'owner' => 'Fabrizio Bresciani',
	],

	// Named in the privacy policy. TODO: confirm the hosting provider of the Plesk server.
	'hosting' => [
		'name' => null,
		'place' => 'Schweiz',
	],

	// Where the contact form sends its messages.
	'contact_recipient' => env('IMMOLARIA_CONTACT_RECIPIENT', 'info@immolaria.ch'),

	// The «Objektart» select of the contact form.
	'property_types' => ['Einfamilienhaus', 'Eigentumswohnung', 'Bauland', 'Mehrfamilienhaus', 'Gewerbe', 'Spezialimmobilie'],

	/*
	 * The main pages in the order of the navigation. The order also sets the direction of the
	 * page transition: going to a page further right slides the new one in from the right.
	 */
	'pages' => [
		'home' => ['label' => 'Start', 'path' => '/'],
		'leistungen' => ['label' => 'Leistungen', 'path' => '/leistungen'],
		'ueber-uns' => ['label' => 'Über uns', 'path' => '/ueber-uns'],
		'ratgeber' => ['label' => 'Ratgeber', 'path' => '/ratgeber'],
		'kontakt' => ['label' => 'Kontakt', 'path' => '/kontakt'],
	],

	// Leistungen: «Kosten und Unterlagen».
	'prices' => [
		['type' => 'Einfamilienhaus', 'note' => 'inkl. Besichtigung und Gutachten', 'price' => 'CHF 1’600–1’800'],
		['type' => 'Eigentumswohnung', 'note' => 'inkl. Besichtigung und Gutachten', 'price' => 'CHF 1’600–1’800'],
		['type' => 'Bauland', 'note' => 'inkl. Baurechtsanalyse und Besichtigung', 'price' => 'ab CHF 1’600'],
		['type' => 'Mehrfamilienhaus', 'note' => 'je nach Komplexität', 'price' => 'ab CHF 1’800'],
		['type' => 'Gewerbe & Spezialimmobilien', 'note' => 'individuelle Offerte', 'price' => 'nach Aufwand'],
	],
	'prices_note' => 'Preise netto (nicht MwSt-pflichtig, Kleinunternehmen)',

	'documents' => [
		'Aktueller Grundbuchauszug',
		'Gebäudeversicherungspolice',
		'Planunterlagen (falls vorhanden)',
		'Aufstellung Investitionen (grössere Investitionen wie z.B. neue Küche oder Fenster, kein Unterhalt)',
	],

	// Über uns: the key facts. Each entry of `text` is a paragraph; lines within it break.
	'facts' => [
		['label' => '2021', 'text' => ['Gründung als Einzelfirma']],
		['label' => '2026', 'text' => ['Umwandlung in die Immolaria GmbH']],
		['label' => 'Qualifikationen', 'text' => [
			"Immobilienbewerter mit eidg. Fachausweis\nImmobilienbewirtschafter mit eidg. Fachausweis",
			"Über 15 Jahre Erfahrung in der Bewertung\nLangjährige Praxis für Banken, Erben und private Eigentümer",
		]],
	],

	/*
	 * Ratgeber: one occasion per tab, each its own URL (/ratgeber/{slug}); the first is /ratgeber.
	 * `focus` is the photo's object-position class, the crop of the design.
	 */
	// Ratgeber: the Grundstückgewinnsteuer calculator of Solver Advisory, linked below the text.
	'ggst_calculator' => 'https://www.solver-advisory.ch/services/digital-tools/ggst-rechner/',

	'occasions' => [
		'kauf-und-verkauf' => [
			'label' => 'Kauf und Verkauf',
			'text' => 'Ob Sie eine Liegenschaft kaufen oder verkaufen: Ein objektiv ermittelter Marktwert gibt Ihnen Sicherheit in der Preisverhandlung. Wir bewerten nach anerkannten Methoden, besichtigen jedes Objekt vor Ort und zeigen nachvollziehbar, wie der Wert zustande kommt. So verhandeln Sie auf Augenhöhe und vermeiden teure Fehleinschätzungen.',
			'photo' => 'ratgeber-kauf-verkauf',
			'alt' => 'Ein Paar im Gespräch auf einer Terrasse mit Blick auf See und Berge.',
			'focus' => 'object-center',
		],
		'erbteilung-und-schenkung' => [
			'label' => 'Erbteilung und Schenkung',
			'text' => 'Wird eine Liegenschaft vererbt oder zu Lebzeiten weitergegeben, braucht es einen Wert, den alle Beteiligten mittragen. Unsere Bewertung schafft diese gemeinsame Basis – für die Erbteilung, für Ausgleichszahlungen unter Geschwistern und gegenüber den Steuerbehörden. Das entlastet Gespräche, die ohnehin oft emotional sind.',
			'photo' => 'ratgeber-erbteilung-schenkung',
			'alt' => 'Zwei Personen gehen am Küchentisch gemeinsam Unterlagen durch.',
			'focus' => 'object-right',
		],
		'scheidung-und-trennung' => [
			'label' => 'Scheidung und Trennung',
			'text' => 'Bei einer Scheidung oder Trennung stellt sich oft die Frage, wer die gemeinsame Liegenschaft übernimmt und zu welchem Betrag. Eine unparteiische Bewertung sorgt für Klarheit und behandelt beide Seiten gleich. Unser Gutachten dient Ihnen und Ihren Rechtsvertretungen als sachliche Grundlage für die Vereinbarung.',
			'photo' => 'ratgeber-scheidung-trennung',
			'alt' => 'Der Eingang eines modernen Hauses mit Umzugskartons vor der Tür.',
			'focus' => 'object-[75%_50%]',
		],
		'banken-und-aemter' => [
			'label' => 'Banken und Ämter',
			'text' => 'Für eine neue Hypothek, eine Erhöhung oder eine Ablösung verlangen Banken eine fundierte Bewertung der Liegenschaft, ebenso Steuerämter und andere Behörden. Als Immobilienbewerter mit eidgenössischem Fachausweis erstellen wir Gutachten, die diesen Anforderungen entsprechen und von Banken und Ämtern anerkannt werden.',
			'photo' => 'ratgeber-banken-aemter',
			'alt' => 'Ein modernes Haus mit Pool in der Abenddämmerung.',
			'focus' => 'object-[85%_50%]',
		],
	],

];
