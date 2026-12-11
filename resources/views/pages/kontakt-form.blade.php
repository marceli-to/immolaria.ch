{{--
	The enquiry form. With JavaScript it posts in the background (resources/js/contact-form.js) and
	swaps itself for the thank-you note; without, the page reloads with errors or the note.
	First name, surname and e-mail are required; the design marks nothing, so the errors say so when it matters.
--}}
<div x-data="contactForm(@js((object) $errors->getMessages()))" class="min-w-0 flex-1">
	@if (session('contact_sent'))
		<div role="status" class="flex flex-col gap-8">
			<p class="text-lead">Vielen Dank für Ihre Anfrage.</p>
			<p>Sie erhalten eine Bestätigung per E-Mail. Wir melden uns so bald wie möglich bei Ihnen.</p>
		</div>
	@else
		<form
			method="POST"
			action="{{ route('contact.store') }}"
			x-show="! sent"
			@submit.prevent="submit"
			novalidate
			class="flex flex-col gap-24"
		>
			@csrf

			{{-- Two columns from sm: Anrede takes the left one, so it lines up with Vorname, E-Mail and PLZ. --}}
			<div class="grid gap-24 sm:grid-cols-2 sm:gap-x-20">
				<x-contact-field name="salutation" label="Anrede" type="select" :options="App\Http\Requests\ContactRequest::SALUTATIONS" :empty="false" />
			</div>
			<div class="grid gap-24 sm:grid-cols-2 sm:gap-x-20">
				<x-contact-field name="first_name" label="Vorname" autocomplete="given-name" required />
				<x-contact-field name="name" label="Name" autocomplete="family-name" required />
			</div>
			<div class="grid gap-24 sm:grid-cols-2 sm:gap-x-20">
				<x-contact-field name="email" label="E-Mail" type="email" autocomplete="email" required />
				<x-contact-field name="phone" label="Telefon" type="tel" autocomplete="tel" />
			</div>
			<x-contact-field name="street" label="Strasse und Nr." autocomplete="street-address" />
			{{-- PLZ and Ort side by side on phones too, the PLZ narrower there. --}}
			<div class="grid grid-cols-3 gap-x-20 sm:grid-cols-2">
				<x-contact-field name="zip" label="PLZ" autocomplete="postal-code" inputmode="numeric" />
				<x-contact-field name="city" label="Ort" autocomplete="address-level2" class="col-span-2 sm:col-span-1" />
			</div>
			<x-contact-field name="property_type" label="Objektart" type="select" :options="config('immolaria.property_types')" />
			<x-contact-field name="message" label="Ihre Nachricht" type="textarea" />

			<div class="flex flex-col gap-8">
				<div
					class="cf-turnstile"
					data-sitekey="{{ config('services.turnstile.site_key') }}"
					data-theme="light"
					data-language="de"
					data-appearance="interaction-only"
				></div>
				<p class="text-xs text-error empty:hidden" x-text="error('cf-turnstile-response')">@error('cf-turnstile-response'){{ $message }}@enderror</p>
			</div>

			<x-button variant="solid" type="submit" ::disabled="sending">
				<span x-show="! sending">Anfrage senden</span>
				<span x-show="sending" x-cloak>Wird gesendet …</span>
			</x-button>

			<p x-show="failed" x-cloak role="alert" class="text-error">
				Das hat leider nicht geklappt. Bitte versuchen Sie es noch einmal oder schreiben Sie uns an
				<a href="mailto:{{ config('immolaria.company.email') }}" class="underline">{{ config('immolaria.company.email') }}</a>.
			</p>
		</form>

		<div x-show="sent" x-cloak x-ref="thanks" tabindex="-1" role="status" class="flex flex-col gap-8 focus:outline-none">
			<p class="text-lead">Vielen Dank<span x-show="name" x-text="', ' + name"></span>.</p>
			<p>Ihre Anfrage ist bei uns angekommen, eine Bestätigung ist unterwegs zu Ihnen. Wir melden uns so bald wie möglich bei Ihnen.</p>
		</div>
	@endif
</div>
