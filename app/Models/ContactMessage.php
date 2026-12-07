<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * An enquiry sent with the contact form. `mailed_at` stays empty when the email to
 * Immolaria failed, so those can be found and passed on by hand.
 */
#[Fillable(['salutation', 'name', 'email', 'phone', 'street', 'zip', 'city', 'property_type', 'message', 'mailed_at'])]
class ContactMessage extends Model
{
	protected function casts(): array
	{
		return [
			'mailed_at' => 'datetime',
		];
	}

	/** The address of the property, on one line, or null when none was given. */
	public function propertyAddress(): ?string
	{
		$place = trim("{$this->zip} {$this->city}");

		return collect([$this->street, $place])->filter()->implode(', ') ?: null;
	}
}
