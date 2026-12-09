<?php

namespace Tests\Feature;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactMailTest extends TestCase
{
	private function mail(string $message): ContactMessageReceived
	{
		$contactMessage = new ContactMessage([
			'salutation' => 'Frau',
			'first_name' => 'Andrea',
			'name' => 'Muster',
			'email' => 'andrea@example.ch',
			'phone' => '+41 79 123 45 67',
			'street' => 'Dorfstrasse 4',
			'zip' => '8335',
			'city' => 'Hittnau',
			'property_type' => 'Bauland',
			'message' => $message,
		]);
		$contactMessage->created_at = now();

		return new ContactMessageReceived($contactMessage);
	}

	public function test_the_html_mail_keeps_line_breaks_and_escapes_what_the_sender_typed(): void
	{
		$html = $this->mail("Guten Tag\n\nA | B & *C* <b>D</b>\nAndrea")->render();

		$this->assertStringContainsString('images/logo-mail.png', $html);
		$this->assertStringContainsString('Guten Tag<br><br>A | B &amp; *C* &lt;b&gt;D&lt;/b&gt;<br>Andrea', $html);
		$this->assertStringContainsString('href="mailto:andrea@example.ch"', $html);
		$this->assertStringContainsString('href="tel:+41791234567"', $html);
		$this->assertStringNotContainsString('All rights reserved', $html);
	}

	public function test_the_text_mail_is_plain(): void
	{
		$mail = $this->mail("Guten Tag\n\nA & B\nAndrea");
		$text = view($mail->content()->text, ['contactMessage' => $mail->contactMessage])->render();

		$this->assertStringContainsString("Name:          Andrea Muster\n", $text);
		$this->assertStringContainsString("Liegenschaft:  Dorfstrasse 4, 8335 Hittnau\n", $text);
		$this->assertStringContainsString("Objektart:     Bauland\n", $text);
		$this->assertStringContainsString("Guten Tag\n\nA & B\nAndrea", $text);
	}

	public function test_replies_go_to_the_sender_only_even_with_a_site_wide_reply_to(): void
	{
		config(['mail.default' => 'array', 'mail.reply_to' => ['address' => 'fb@immolaria.ch', 'name' => 'Immolaria GmbH']]);

		Mail::to('fb@immolaria.ch')->send($this->mail('Guten Tag'));

		$replyTo = Mail::mailer('array')->getSymfonyTransport()->messages()->first()->getOriginalMessage()->getReplyTo();
		$this->assertSame(['andrea@example.ch'], array_map(fn ($address) => $address->getAddress(), $replyTo));
	}
}
