<?php

namespace App\Mail\Ticket;

use App\Models\SupportMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TicketUpdatedMail extends Mailable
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
        $changes = $ticket->getChanges();
        $changedField = array_keys($changes)[0];
        $changedValue = array_values($changes)[0];
        $updatedMessage =  "The $changedField has been updated to $changedValue";

        if($changedField == 'assigned_to'){
            $updatedMessage =  "The ticket has been assigned to {$ticket->assignedTo->name}";
        }

        if($changedField == 'customer_id'){
            $updatedMessage =  "Customer #{$ticket->customer_id}, {$ticket->customer->name} has been assigned to this ticket";
        }

        if($changedField == 'store_id'){
            $updatedMessage =  "Store #{$ticket->store_id}, {$ticket->store->name} has been assigned to this ticket";
        }

        return $this->subject("Ticket #$ticket->id has been updated!")
            ->view('emails.ticket_updated', compact('ticket', 'updatedMessage'));
    }
}
