<?php

namespace App\Mail;

use App\Models\ContactMessage;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Symfony\Component\Mime\Address as SymfonyAddress;
use Symfony\Component\Mime\Email;

/**
 * The contact form message as it arrives at Immolaria; replying answers the sender. The sender
 * replaces the site-wide reply-to (mail.reply_to), which would otherwise be added beside it.
 */
class ContactMessageReceived extends Mailable
{
	public function __construct(public readonly ContactMessage $contactMessage)
	{
		$this->withSymfonyMessage(function (Email $message) {
			$message->replyTo(new SymfonyAddress($this->contactMessage->email, $this->contactMessage->fullName()));
		});
	}

	public function envelope(): Envelope
	{
		return new Envelope(
			replyTo: [new Address($this->contactMessage->email, $this->contactMessage->fullName())],
			subject: "Anfrage von {$this->contactMessage->fullName()}",
		);
	}

	public function content(): Content
	{
		return new Content(markdown: 'mail.contact-message', text: 'mail.contact-message-text');
	}
}
