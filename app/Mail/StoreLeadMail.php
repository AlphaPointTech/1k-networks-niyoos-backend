<?php

namespace App\Mail;

use App\Models\Customer;
use App\Models\StoreLead;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class StoreLeadMail extends Mailable
{
    use Queueable, SerializesModels;

    private StoreLead $storeLead;
    private Customer $customer;
    private $appVersion;

    /**
     * Create a new message instance.
     *
     * @param StoreLead $storeLead
     * @param Customer $customer
     */
    public function __construct(StoreLead $storeLead, Customer $customer, $appVersion)
    {
        $this->storeLead = $storeLead;
        $this->customer = $customer;
        $this->appVersion = $appVersion;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.store_lead', ["data" => $this->storeLead, "customer" => $this->customer, "app_version" => $this->appVersion])
            ->subject("Store lead - {$this->storeLead->mobile}");
    }
}
