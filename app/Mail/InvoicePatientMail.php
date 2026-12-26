<?php

namespace App\Mail;

use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvoicePatientMail extends Mailable
{
use Queueable, SerializesModels;

public function __construct(public Invoice $invoice)
{
}

public function envelope(): Envelope
{
return new Envelope(
subject: 'فاتورة الكشف رقم ' . $this->invoice->invoice_id,
);
}

public function content(): Content
{
return new Content(
view: 'emails.invoice-patient',
);
}
}
