{{-- Plain text: nothing is HTML-escaped. --}}
@php
	$company = config('immolaria.company');
@endphp
{!! $contactMessage->greeting() !!}

Vielen Dank für Ihre Anfrage. Sie ist bei uns angekommen, und wir melden uns so bald wie möglich bei Ihnen.

Falls Sie in der Zwischenzeit Fragen haben, erreichen Sie uns unter {!! $company['phone'] !!} oder per Antwort auf diese E-Mail.

Freundliche Grüsse
{!! $company['owner'] !!}
{!! $company['name'] !!}

--
{!! $company['name'] !!} · {!! $company['street'] !!} · {!! $company['zip'] !!} {!! $company['city'] !!} · {!! $company['website'] !!}
