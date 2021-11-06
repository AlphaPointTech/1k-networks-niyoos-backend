<?php

namespace App\Listeners\Ticket;

use App\Events\Ticket\TicketCreated;
use App\Mail\Ticket\TicketCreatedMail;
use Illuminate\Support\Facades\Mail;

class AfterTicketCreated
{
    // /**
    //  * Create the event listener.
    //  *
    //  * @return void
    //  */
    // public function __construct()
    // {
    //     //
    // }

    // /**
    //  * Handle the event.
    //  *
    //  * @param TicketCreated $event
    //  * @return void
    //  */
    // public function handle(TicketCreated $event)
    // {
    //     $ticket = $event->getTicket();
    //     Mail::to(config('mail.support_team_addresses'))->send(
    //         new TicketCreatedMail($ticket)
    //     );

    //     //TODO:Send Confirmation Mail/SMS.
    // }
}
