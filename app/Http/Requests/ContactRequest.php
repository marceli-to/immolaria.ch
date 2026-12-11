<?php

namespace App\Http\Requests;

use App\Rules\Turnstile;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * The enquiry form on /kontakt. First name, surname and email are required; the property type is one of
 * config('immolaria.property_types'); the Turnstile token must check out with Cloudflare.
 */
class ContactRequest extends FormRequest
{
	public const SALUTATIONS = ['Frau', 'Herr', 'Familie', 'Firma'];

	private const FIELDS = ['salutation', 'first_name', 'name', 'email', 'phone', 'street', 'zip', 'city', 'property_type', 'message'];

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
			'first_name' => ['required', 'string', 'max:100'],
			'name' => ['required', 'string', 'max:100'],
			'email' => ['required', 'email:rfc', 'max:255'],
			'phone' => ['nullable', 'string', 'max:40', 'regex:/^[0-9+()\/.\s-]+$/'],
			'street' => ['nullable', 'string', 'max:200'],
			'zip' => ['nullable', 'string', 'max:10'],
			'city' => ['nullable', 'string', 'max:100'],
			'property_type' => ['nullable', Rule::in(config('immolaria.property_types'))],
			'message' => ['nullable', 'string', 'max:5000'],
			'cf-turnstile-response' => ['bail', 'required', new Turnstile($this->ip())],
		];
	}

	public function messages(): array
	{
		return [
			'first_name.required' => 'Vorname fehlt',
			'name.required' => 'Name fehlt',
			'email.required' => 'E-Mail fehlt',
			'email.email' => 'E-Mail ungültig',
			'phone.regex' => 'Telefon ungültig',
			'salutation.in' => 'Anrede ungültig',
			'property_type.in' => 'Objektart ungültig',
			'cf-turnstile-response.required' => 'Sicherheitsprüfung fehlt',
			'*.max' => 'Zu lang (max. :max Zeichen)',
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
