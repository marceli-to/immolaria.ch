{{-- The confirmation for the sender of the contact form. --}}
@php
	$company = config('immolaria.company');
@endphp
<x-mail::message>
<p>{{ $contactMessage->greeting() }}</p>

<p>Vielen Dank für Ihre Anfrage. Sie ist bei uns angekommen, und wir melden uns so bald wie möglich bei Ihnen.</p>

<p>Falls Sie in der Zwischenzeit Fragen haben, erreichen Sie uns unter <a href="tel:+41{{ str_replace(' ', '', substr($company['phone'], 1)) }}">{{ $company['phone'] }}</a> oder per Antwort auf diese E-Mail.</p>

<p>Freundliche Grüsse<br>{{ $company['owner'] }}<br>{{ $company['name'] }}</p>
</x-mail::message>
