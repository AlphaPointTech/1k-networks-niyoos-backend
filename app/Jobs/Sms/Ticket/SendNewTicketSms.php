<?php

namespace App\Jobs\Sms\Ticket;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Ticket;
use App\Helpers\Sms\Sms;
use Illuminate\Support\Facades\App;


class SendNewTicketSms implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $ticket;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Ticket $ticket)
    {
        $this->ticket = $ticket;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        if (!empty($this->ticket->customer_id)) {
            $customer = $this->ticket->customer;
            $sms = new Sms();
            $sms->driver('gupshup_txn')
                ->send($customer->mobile, 'sms.ticket.new', ['first_name' => $customer->first_name, 'ticket_number' => $this->ticket->number]);
        }
    }
}
