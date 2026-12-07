{{--
	Logo and navigation; below 1024px a burger opens the menu, a Midnight sheet with the negative logo.
	current: the key of the page whose link is underlined.
--}}
@props(['current' => null])

@php
	$pages = collect(config('immolaria.pages'))->except('home');
	$company = config('immolaria.company');
@endphp

<header
	x-data="{ open: false }"
	@keydown.escape.window="open = false"
	{{ $attributes->class('site-header relative z-20') }}
>
	<div class="container-site flex items-center justify-between pt-20 lg:items-start lg:pt-40">
		<a href="{{ route('home') }}" class="block w-150 lg:w-251" aria-label="Immolaria – zur Startseite">
			<img src="{{ asset('images/svg/logo-immolaria.svg') }}" alt="Immolaria" width="264" height="46" class="h-auto w-full">
		</a>

		<nav aria-label="Hauptnavigation" class="hidden gap-52 lg:mt-28 lg:flex">
			@foreach ($pages as $key => $page)
				<a
					href="{{ url($page['path']) }}"
					@if ($key === $current) aria-current="page" @endif
					class="group flex flex-col gap-4 font-bold"
				>
					{{ $page['label'] }}
					<span class="h-1 w-full bg-current opacity-0 transition-opacity duration-200 group-hover:opacity-100 group-aria-[current=page]:opacity-100" aria-hidden="true"></span>
				</a>
			@endforeach
		</nav>

		<button
			type="button"
			class="-mr-8 flex size-44 cursor-pointer flex-col items-center justify-center gap-4 lg:hidden"
			@click="open = true"
			aria-controls="menu"
			:aria-expanded="open"
		>
			<span class="sr-only">Menü öffnen</span>
			<span class="h-2 w-24 bg-midnight"></span>
			<span class="h-2 w-24 bg-midnight"></span>
			<span class="h-2 w-24 bg-midnight"></span>
		</button>
	</div>

	{{--
		The page behind the menu is never locked (no overflow: hidden on html), so nothing shifts when it
		opens or closes; the page keeps its scrollbar beside it. The menu only scrolls when it doesn't fit
		(a phone held sideways), and then contains its scrolling.
	--}}
	<div
		id="menu"
		x-show="open"
		x-cloak
		x-transition.opacity.duration.200ms
		x-trap="open"
		role="dialog"
		aria-modal="true"
		aria-label="Menü"
		class="fixed inset-0 z-50 flex flex-col justify-between overflow-y-auto overscroll-contain bg-midnight text-white lg:hidden"
	>
		<div class="flex flex-col gap-48">
			{{-- Same box as the header row above, so the logo stays put when the menu opens. --}}
			<div class="container-site flex items-center justify-between pt-20">
				<a href="{{ route('home') }}" class="block w-150" aria-label="Immolaria – zur Startseite">
					<img src="{{ asset('images/svg/logo-immolaria-negativ.svg') }}" alt="" width="264" height="46" class="h-auto w-full">
				</a>
				<button type="button" class="relative -mr-8 size-44 cursor-pointer" @click="open = false">
					<span class="sr-only">Menü schliessen</span>
					<span class="absolute top-1/2 left-1/2 h-2 w-26 -translate-1/2 rotate-45 bg-white"></span>
					<span class="absolute top-1/2 left-1/2 h-2 w-26 -translate-1/2 -rotate-45 bg-white"></span>
				</button>
			</div>

			<nav aria-label="Hauptnavigation" class="container-site flex flex-col gap-8">
				@foreach ($pages as $key => $page)
					<a
						href="{{ url($page['path']) }}"
						@if ($key === $current) aria-current="page" @endif
						@click="open = false"
						class="self-start text-xl font-bold underline-offset-8 hover:underline aria-[current=page]:underline"
					>{{ $page['label'] }}</a>
				@endforeach
			</nav>
		</div>

		<div class="container-site flex flex-col gap-20 pt-48 pb-36">
			<address class="not-italic">
				<strong>{{ $company['name'] }}</strong><br>
				{{ $company['street'] }}<br>
				{{ $company['zip'] }} {{ $company['city'] }}
			</address>
			<p>
				<a href="tel:+41{{ str_replace(' ', '', substr($company['phone'], 1)) }}" class="hover:underline">{{ $company['phone'] }}</a><br>
				<a href="mailto:{{ $company['email'] }}" class="hover:underline">{{ $company['email'] }}</a>
			</p>
			<ul class="flex flex-wrap gap-x-24 text-xs">
				<li><a href="{{ route('impressum') }}" class="hover:underline">Impressum</a></li>
				<li><a href="{{ route('datenschutz') }}" class="hover:underline">Datenschutz</a></li>
				<li><a href="https://stoz.ch" target="_blank" rel="noopener" class="hover:underline">Design by Stoz</a></li>
			</ul>
		</div>
	</div>
</header>
