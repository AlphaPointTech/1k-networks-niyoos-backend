<?php

namespace App\Listeners\Ticket;

use App\Events\Ticket\TicketUpdated;
use App\Mail\Ticket\TicketUpdatedMail;
use Illuminate\Support\Facades\Mail;

class AfterTicketUpdated
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param TicketUpdated $event
     * @return void
     */
    // public function handle(TicketUpdated $event)
    // {
    //     $ticket = $event->getTicket();
    //     if($ticket->wasChanged()) {
    //         Mail::to(config('mail.support_team_addresses'))->send(
    //             new TicketUpdatedMail($ticket)
    //         );
    //     }
    //     //ToDo: Handle other notifications on ticket updating.
    // }
}
