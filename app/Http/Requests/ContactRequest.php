<?php

namespace App\Http\Requests;

use App\Rules\Turnstile;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * The enquiry form on /kontakt. Name and email are required; the property type is one of
 * the price list; the Turnstile token must check out with Cloudflare.
 */
class ContactRequest extends FormRequest
{
	public const SALUTATIONS = ['Frau', 'Herr', 'Familie', 'Firma'];

	private const FIELDS = ['salutation', 'name', 'email', 'phone', 'street', 'zip', 'city', 'property_type', 'message'];

	public function authorize(): bool
	{
		return true;
	}

	protected function prepareForValidation(): void
	{
		$this->merge(collect(self::FIELDS)
			->mapWithKeys(fn (string $field) => [$field => is_string($this->input($field)) ? trim($this->input($field)) : $this->input($field)])
			->all());
	}

	public function rules(): array
	{
		return [
			'salutation' => ['nullable', Rule::in(self::SALUTATIONS)],
			'name' => ['required', 'string', 'max:200'],
			'email' => ['required', 'email:rfc', 'max:255'],
			'phone' => ['nullable', 'string', 'max:40', 'regex:/^[0-9+()\/.\s-]+$/'],
			'street' => ['nullable', 'string', 'max:200'],
			'zip' => ['nullable', 'string', 'max:10'],
			'city' => ['nullable', 'string', 'max:100'],
			'property_type' => ['nullable', Rule::in(collect(config('immolaria.prices'))->pluck('type'))],
			'message' => ['nullable', 'string', 'max:5000'],
			'cf-turnstile-response' => ['bail', 'required', new Turnstile($this->ip())],
		];
	}

	public function messages(): array
	{
		return [
			'name.required' => 'Bitte geben Sie Ihren Namen an.',
			'email.required' => 'Bitte geben Sie Ihre E-Mail-Adresse an.',
			'email.email' => 'Diese E-Mail-Adresse sieht nicht richtig aus.',
			'phone.regex' => 'Bitte nur Ziffern, Leerzeichen und + ( ) - / verwenden.',
			'salutation.in' => 'Bitte wählen Sie eine der Anreden.',
			'property_type.in' => 'Bitte wählen Sie eine der Objektarten.',
			'cf-turnstile-response.required' => 'Bitte bestätigen Sie, dass Sie kein Roboter sind.',
			'*.max' => 'Dieser Eintrag ist zu lang (höchstens :max Zeichen).',
		];
	}

	/** The validated input as the attributes of a contact message. */
	public function messageAttributes(): array
	{
		return collect($this->validated())
			->except('cf-turnstile-response')
			->map(fn ($value) => $value === '' ? null : $value)
			->all();
	}
}
