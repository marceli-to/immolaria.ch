<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * The Ratgeber: /ratgeber shows the first occasion, /ratgeber/{slug} the others. The first one's
 * own address redirects to /ratgeber, so each occasion has exactly one address.
 */
class RatgeberController extends Controller
{
	public function __invoke(?string $occasion = null): View|RedirectResponse
	{
		$occasions = config('immolaria.occasions');
		$first = array_key_first($occasions);

		if ($occasion === $first) {
			return redirect()->route('ratgeber', status: 301);
		}

		abort_unless($occasion === null || isset($occasions[$occasion]), 404);

		return view('pages.ratgeber', ['current' => $occasion ?? $first]);
	}
}
