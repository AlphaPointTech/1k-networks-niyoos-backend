<?php

namespace App\Jobs;

use App\Mail\StoreLeadMail;
use App\Models\Customer;
use App\Models\StoreLead;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Mail;

class SendStoreLeadMail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private StoreLead $storeLead;
    private Customer $customer;
    private $appVersion;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(StoreLead $storeLead, Customer $customer, $appVersion)
    {
        $this->storeLead = $storeLead;
        $this->customer = $customer;
        $this->appVersion = $appVersion;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        if (App::environment('production')) {
            Mail::to(array('biz_dev@niyotail.com', 'sachin@niyotail.com', 'nishant@niyotail.com'))
                ->send(new StoreLeadMail($this->storeLead, $this->customer, $this->appVersion));
        }
    }
}
