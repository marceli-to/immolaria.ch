{{--
	The frame of every page: a full-height panel with its background, the header, the content, an
	optional photo column on the right (aside) and the footer. On wide screens the pages slide into
	each other (see the view transition rules in app.css and the script below).

	page:  the key of the page in config('immolaria.pages'), for the active link (null for legal pages)
	tone:  'light' for white header details and footer on a photo (Home), 'dark' otherwise
	footer-tone: the footer's tone where it differs from the page's (see site-footer)
--}}
@props([
	'title' => 'Immolaria – Immobilienbewertung',
	'description' => 'Unabhängige Immobilienbewertungen mit Besichtigung vor Ort – für private Eigentümer, Erben, Käufer, Banken und Behörden. Immolaria GmbH, Hittnau (ZH).',
	'page' => null,
	'tone' => 'dark',
	'footerTone' => null,
])

@php
	// Built from APP_URL, so the canonical address stays the same whichever host the request came in on.
	$canonical = rtrim(config('app.url'), '/').(request()->is('/') ? '/' : '/'.request()->path());
	$company = config('immolaria.company');

	// Built here, not inline: Blade would read '@context' in the template as its @context directive.
	$structuredData = [
		'@context' => 'https://schema.org',
		'@type' => 'ProfessionalService',
		'name' => 'Immolaria',
		'legalName' => $company['name'],
		'description' => $description,
		'url' => rtrim(config('app.url'), '/').'/',
		'logo' => asset('images/svg/logo-immolaria.svg'),
		'image' => asset('images/og.png'),
		'email' => $company['email'],
		'telephone' => '+41 '.substr($company['phone'], 1),
		'address' => [
			'@type' => 'PostalAddress',
			'streetAddress' => $company['street'],
			'postalCode' => $company['zip'],
			'addressLocality' => $company['city'],
			'addressRegion' => $company['region'],
			'addressCountry' => $company['country'],
		],
		'areaServed' => 'CH',
		'founder' => ['@type' => 'Person', 'name' => $company['owner']],
	];

	// The order the pages slide in, and the Ratgeber occasions, for the transition script.
	$order = collect(config('immolaria.pages'))->pluck('path')->push('/impressum', '/datenschutz')->values();
	$occasions = array_keys(config('immolaria.occasions'));

	// Google Tag Manager, GA4 is set up in the container. Only where GOOGLE_TAG_MANAGER_ID is set (production).
	$gtm = config('services.google_tag_manager.id');
@endphp

<!DOCTYPE html>
<html lang="de-CH">
<head>
	<meta charset="utf-8">
	@if ($gtm)
		<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer',@json($gtm));</script>
	@endif
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>{{ $title }}</title>
	<meta name="description" content="{{ $description }}">
	<link rel="canonical" href="{{ $canonical }}">
	@unless (app()->isProduction())
		{{-- Local and staging stay out of search results, also when a crawler ignores robots.txt. --}}
		<meta name="robots" content="noindex, nofollow">
	@endunless
	<meta name="theme-color" content="#ffffff">

	<meta property="og:type" content="website">
	<meta property="og:locale" content="de_CH">
	<meta property="og:site_name" content="Immolaria">
	<meta property="og:title" content="{{ $title }}">
	<meta property="og:description" content="{{ $description }}">
	<meta property="og:url" content="{{ $canonical }}">
	<meta property="og:image" content="{{ asset('images/og.png') }}">
	<meta property="og:image:width" content="1200">
	<meta property="og:image:height" content="630">
	<meta property="og:image:alt" content="Das Logo von Immolaria über den Worten: Ihre Liegenschaft, unser Fachwissen.">
	<meta name="twitter:card" content="summary_large_image">

	<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
	<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
	<link rel="icon" type="image/png" sizes="96x96" href="{{ asset('images/favicon-96x96.png') }}">
	<link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
	<link rel="manifest" href="{{ asset('site.webmanifest') }}">

	<script type="application/ld+json">
		{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
	</script>

	{{--
		Page transitions. Inline and in the head, because pagereveal fires before the first paint.
		Both pages work out where the visitor goes: to a page further right in the navigation is
		forward, further left is back, another Ratgeber occasion is occasion-forward / -back. That
		lands in html[data-vt], which names the parts that move (app.css). Anything else (a reload,
		the same page, a narrow screen, reduced motion) skips the transition. Leaving a page that is
		scrolled (to the footer of a legal page, say) is a plain cross-fade: the header, the footer and
		the content would otherwise slide by the scroll distance. The old page tells the new one in
		sessionStorage, so both pick the same kind.
	--}}
	<script>
		(() => {
			const order = @json($order);
			const occasions = @json($occasions);
			const wide = matchMedia('(min-width: 64rem) and (prefers-reduced-motion: no-preference)');

			const place = (url) => {
				const path = new URL(url, location.href).pathname.replace(/\/+$/, '') || '/';
				const ratgeber = path.match(/^\/ratgeber(?:\/([^/]+))?$/);

				return ratgeber
					? { page: order.indexOf('/ratgeber'), occasion: occasions.indexOf(ratgeber[1] ?? occasions[0]) }
					: { page: order.indexOf(path), occasion: -1 };
			};

			const kind = (from, to) => {
				if (! from || ! to || ! wide.matches) return null;
				const a = place(from);
				const b = place(to);
				if (a.page < 0 || b.page < 0) return null;
				if (a.page !== b.page) return b.page > a.page ? 'forward' : 'back';
				if (a.occasion < 0 || b.occasion < 0 || a.occasion === b.occasion) return null;
				return b.occasion > a.occasion ? 'occasion-forward' : 'occasion-back';
			};

			const run = (transition, from, to, scrolled) => {
				if (! transition) return;
				let type = kind(from, to);
				if (! type) return transition.skipTransition();
				if (scrolled) type = 'fade';
				document.documentElement.dataset.vt = type;
				transition.finished.finally(() => delete document.documentElement.dataset.vt);
			};

			addEventListener('pageswap', (event) => {
				const scrolled = scrollY > 0;
				sessionStorage.setItem('vt-scrolled', scrolled ? '1' : '');
				run(event.viewTransition, location.href, event.activation?.entry?.url, scrolled);
			});
			addEventListener('pagereveal', (event) => {
				const scrolled = sessionStorage.getItem('vt-scrolled') === '1';
				sessionStorage.removeItem('vt-scrolled');
				run(event.viewTransition, window.navigation?.activation?.from?.url ?? document.referrer, location.href, scrolled);
			});
		})();
	</script>

	{{--
		Chrome renders a page while the pointer rests on its link, so the transition starts at once with
		the photos in place. Kontakt is only fetched: prerendering it would start Turnstile unseen.
	--}}
	<script type="speculationrules">
		{
			"prerender": [{ "where": { "and": [{ "href_matches": "/*" }, { "not": { "href_matches": "/kontakt" } }] }, "eagerness": "moderate" }],
			"prefetch": [{ "where": { "href_matches": "/kontakt" }, "eagerness": "moderate" }]
		}
	</script>

	{{ $head ?? '' }}
	@stack('head')

	@fonts

	@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
	@if ($gtm)
		<noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $gtm }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
	@endif
	<a href="#inhalt" class="sr-only focus:not-sr-only focus:fixed focus:top-12 focus:left-12 focus:z-50 focus:bg-white focus:px-16 focus:py-8">Zum Inhalt springen</a>

	<div class="page-frame relative isolate flex min-h-svh flex-col overflow-x-clip lg:min-h-[max(100svh,720px)]">
		<div class="page-bg absolute inset-0 -z-10 overflow-clip" aria-hidden="true">
			{{ $background ?? '' }}
		</div>

		<x-site-header :current="$page" />

		<main id="inhalt" class="page-content relative flex flex-1 flex-col">
			{{ $slot }}
		</main>

		@isset($aside)
			{{-- A photo column: below the content on small screens, the right two fifths on wide ones. --}}
			<div {{ $aside->attributes->class('page-aside relative lg:absolute lg:inset-y-0 lg:right-0 lg:w-2/5') }}>
				{{ $aside }}
			</div>
		@endisset

		<x-site-footer :tone="$footerTone ?? $tone" />
	</div>
</body>
</html>
