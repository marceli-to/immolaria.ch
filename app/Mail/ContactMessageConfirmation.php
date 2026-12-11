<?php

namespace App\Mail;

use App\Models\ContactMessage;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * The confirmation for whoever sent the contact form. Replies go to the site-wide reply-to (mail.reply_to).
 * It repeats nothing of what was typed apart from the name, so the form can't send someone else's text
 * in Immolaria's name to any address.
 */
class ContactMessageConfirmation extends Mailable
{
	public function __construct(public readonly ContactMessage $contactMessage) {}

	public function envelope(): Envelope
	{
		return new Envelope(subject: 'Ihre Anfrage bei Immolaria');
	}

	public function content(): Content
	{
		return new Content(markdown: 'mail.contact-confirmation', text: 'mail.contact-confirmation-text');
	}
}
