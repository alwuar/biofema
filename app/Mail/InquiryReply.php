<?php

namespace App\Mail;

use App\Models\Inquiry;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Respuesta de Biofema al cliente, enviada desde el panel. */
class InquiryReply extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Inquiry $inquiry) {}

    public function envelope(): Envelope
    {
        $contact = Setting::get('email') ?: Setting::get('orders_email');

        return new Envelope(
            replyTo: $contact ? [new Address($contact, 'Biofema')] : [],
            subject: 'Respuesta a tu '.mb_strtolower($this->inquiry->typeLabel()).' – Biofema',
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.inquiry-reply');
    }
}
