<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * An enquiry sent with the contact form; `name` is the surname. `mailed_at` stays empty when the email to
 * Immolaria failed, so those can be found and passed on by hand.
 */
#[Fillable(['salutation', 'first_name', 'name', 'email', 'phone', 'street', 'zip', 'city', 'property_type', 'message', 'mailed_at'])]
class ContactMessage extends Model
{
	protected function casts(): array
	{
		return [
			'mailed_at' => 'datetime',
		];
	}

	/** First name and surname (messages from before the split have only `name`, the full name). */
	public function fullName(): string
	{
		return trim("{$this->first_name} {$this->name}");
	}

	/** «Guten Tag Frau Muster», for the confirmation mail; with the full name where the salutation doesn't fit before a surname. */
	public function greeting(): string
	{
		return in_array($this->salutation, ['Frau', 'Herr', 'Familie'], true) && $this->first_name
			? "Guten Tag {$this->salutation} {$this->name}"
			: "Guten Tag {$this->fullName()}";
	}

	/** The address of the property, on one line, or null when none was given. */
	public function propertyAddress(): ?string
	{
		$place = trim("{$this->zip} {$this->city}");

		return collect([$this->street, $place])->filter()->implode(', ') ?: null;
	}
}
