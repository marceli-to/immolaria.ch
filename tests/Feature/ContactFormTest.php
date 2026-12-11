<?php

namespace Tests\Feature;

use App\Mail\ContactMessageConfirmation;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
	use RefreshDatabase;

	private const VERIFY_URL = 'challenges.cloudflare.com/turnstile/v0/siteverify';

	private function input(array $overrides = []): array
	{
		return array_merge([
			'salutation' => 'Frau',
			'first_name' => 'Anna',
			'name' => 'Muster',
			'email' => 'anna@example.ch',
			'phone' => '+41 79 123 45 67',
			'street' => 'Dorfstrasse 4',
			'zip' => '8335',
			'city' => 'Hittnau',
			'property_type' => 'Einfamilienhaus',
			'message' => 'Wir möchten unser Haus verkaufen.',
			'cf-turnstile-response' => 'token',
		], $overrides);
	}

	private function turnstile(bool $success): void
	{
		Http::fake([self::VERIFY_URL => Http::response(['success' => $success])]);
	}

	public function test_a_message_is_stored_and_mailed_to_immolaria(): void
	{
		Mail::fake();
		$this->turnstile(true);

		$this->postJson('/kontakt', $this->input())
			->assertCreated()
			->assertJsonPath('data.name', 'Anna Muster')
			->assertJsonMissingPath('data.email');

		$message = ContactMessage::sole();
		$this->assertSame('Dorfstrasse 4, 8335 Hittnau', $message->propertyAddress());
		$this->assertNotNull($message->mailed_at);

		Mail::assertSent(ContactMessageReceived::class, function (ContactMessageReceived $mail) {
			return $mail->hasTo(config('immolaria.contact_recipient'))
				&& $mail->hasReplyTo('anna@example.ch')
				&& $mail->hasSubject('Anfrage von Anna Muster');
		});

		Mail::assertSent(ContactMessageConfirmation::class, function (ContactMessageConfirmation $mail) {
			return $mail->hasTo('anna@example.ch') && $mail->hasSubject('Ihre Anfrage bei Immolaria');
		});

		Http::assertSent(fn ($request) => $request['response'] === 'token'
			&& $request['secret'] === config('services.turnstile.secret_key'));
	}

	public function test_the_confirmation_greets_by_salutation_and_repeats_nothing_else(): void
	{
		$message = ContactMessage::create($this->input(['message' => 'Kaufen Sie jetzt!']));

		(new ContactMessageConfirmation($message))
			->assertSeeInHtml('Guten Tag Frau Muster')
			->assertSeeInHtml('044 515 20 25')
			->assertDontSeeInHtml('Kaufen Sie jetzt!')
			->assertSeeInText('Guten Tag Frau Muster');

		$this->assertSame('Guten Tag Anna Muster', ContactMessage::make($this->input(['salutation' => 'Firma']))->greeting());
	}

	public function test_the_property_types_can_be_chosen(): void
	{
		Mail::fake();
		$this->turnstile(true);

		$this->get('/kontakt')->assertSee('<option value="Spezialimmobilie"', false)->assertSee('<option value="Gewerbe"', false);
		$this->postJson('/kontakt', $this->input(['property_type' => 'Spezialimmobilie']))->assertCreated();
		$this->postJson('/kontakt', $this->input(['property_type' => 'Gewerbe & Spezialimmobilien']))->assertJsonValidationErrors('property_type');
	}

	public function test_the_mail_renders_the_message(): void
	{
		$message = ContactMessage::create($this->input());

		(new ContactMessageReceived($message))
			->assertSeeInHtml('Anna Muster')
			->assertSeeInHtml('anna@example.ch')
			->assertSeeInHtml('Dorfstrasse 4, 8335 Hittnau')
			->assertSeeInHtml('Einfamilienhaus')
			->assertSeeInHtml('Wir möchten unser Haus verkaufen.');
	}

	public function test_only_the_names_and_email_are_required(): void
	{
		Mail::fake();
		$this->turnstile(true);

		$this->postJson('/kontakt', $this->input(['salutation' => '', 'phone' => '', 'street' => '', 'zip' => '', 'city' => '', 'property_type' => '', 'message' => '']))->assertCreated();

		$message = ContactMessage::sole();
		$this->assertNull($message->salutation);
		$this->assertNull($message->phone);
		$this->assertNull($message->propertyAddress());
		$this->assertNull($message->property_type);
		$this->assertNull($message->message);
	}

	public function test_required_fields_are_checked(): void
	{
		$this->turnstile(true);

		$this->postJson('/kontakt', $this->input(['first_name' => '', 'name' => ' ', 'email' => 'nope', 'salutation' => 'Dr.', 'property_type' => 'Schloss']))
			->assertUnprocessable()
			->assertJsonValidationErrors(['first_name', 'name', 'email', 'salutation', 'property_type'])
			->assertJsonPath('errors.email.0', 'E-Mail ungültig');

		$this->assertDatabaseEmpty('contact_messages');
	}

	public function test_a_failed_turnstile_check_rejects_the_message(): void
	{
		Mail::fake();
		$this->turnstile(false);

		$this->postJson('/kontakt', $this->input())->assertUnprocessable()->assertJsonValidationErrors('cf-turnstile-response');

		$this->assertDatabaseEmpty('contact_messages');
		Mail::assertNothingSent();
	}

	public function test_a_missing_turnstile_token_does_not_call_cloudflare(): void
	{
		Http::fake();

		$this->postJson('/kontakt', $this->input(['cf-turnstile-response' => '']))->assertJsonValidationErrors('cf-turnstile-response');

		Http::assertNothingSent();
	}

	public function test_the_message_is_kept_when_the_mail_fails(): void
	{
		$this->turnstile(true);
		Mail::shouldReceive('to')->andThrow(new \RuntimeException('SMTP down'));

		$this->postJson('/kontakt', $this->input())->assertCreated();

		$this->assertNull(ContactMessage::sole()->mailed_at);
	}

	public function test_without_javascript_the_form_redirects_back_with_a_thank_you(): void
	{
		Mail::fake();
		$this->turnstile(true);

		$this->post('/kontakt', $this->input())->assertRedirect(route('kontakt'));

		$this->get('/kontakt')->assertSee('Vielen Dank für Ihre Anfrage.');
	}

	public function test_without_javascript_an_error_takes_the_place_of_the_label(): void
	{
		$this->turnstile(true);

		$this->from('/kontakt')->post('/kontakt', $this->input(['name' => '']))->assertRedirect('/kontakt');

		$this->get('/kontakt')
			->assertSee('>Name fehlt</label>', false)
			->assertSee('>E-Mail</label>', false)
			->assertSee('aria-invalid="true"', false);
	}

	public function test_the_first_salutation_is_preselected(): void
	{
		$html = $this->get('/kontakt')->getContent();

		preg_match('#<select\s+id="kontakt-salutation".*?</select>#s', $html, $salutation);
		preg_match('#<select\s+id="kontakt-property_type".*?</select>#s', $html, $type);

		// No empty option, so the browser selects «Frau»; the property type keeps its empty start.
		$this->assertStringNotContainsString('<option value="">', $salutation[0]);
		$this->assertMatchesRegularExpression('#^<select.*?>\s*<option value="Frau"#s', $salutation[0]);
		$this->assertStringContainsString('<option value="">', $type[0]);
	}

	public function test_the_form_is_rate_limited(): void
	{
		Mail::fake();
		$this->turnstile(true);

		for ($i = 0; $i < 5; $i++) {
			$this->postJson('/kontakt', $this->input())->assertCreated();
		}

		$this->postJson('/kontakt', $this->input())->assertTooManyRequests();
	}
}
