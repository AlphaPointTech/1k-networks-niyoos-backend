<?php

namespace App\Jobs\Sms\Otp;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Customer;
use App\Helpers\Sms\Sms;
use Illuminate\Support\Facades\App;

class SendOtpToCustomer implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $customer;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Customer $customer)
    {
        $this->customer = $customer;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        if (App::environment('production')) {
            $sms=new Sms();
            $sms->driver('gupshup')->send($this->customer->mobile, 'sms.otp', ['otp' => $this->customer->otp]);
        }
    }
}
