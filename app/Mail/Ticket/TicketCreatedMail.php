<?php

namespace App\Mail\Ticket;

use App\Models\SupportMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TicketCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @var SupportMessage
     */
    private SupportMessage $ticket;

    /**
     * Create a new message instance.
     *
     * @param SupportMessage $ticket
     */
    public function __construct(SupportMessage $ticket)
    {
        $this->ticket = $ticket;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $ticket = $this->ticket;
        return $this->subject("New Support Message : $ticket->title")
            ->view('emails.ticket_created', compact('ticket'));
    }
}
