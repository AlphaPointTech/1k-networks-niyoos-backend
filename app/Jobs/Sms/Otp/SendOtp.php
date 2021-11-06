<?php

namespace App\Jobs\Sms\Otp;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Agent;
use App\Helpers\Sms\Sms;
use Illuminate\Support\Facades\App;

class SendOtp implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Agent $agent)
    {
        $this->agent = $agent;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        if (App::environment('production')) {
            $sms = new Sms();
            $sms->driver('gupshup')->send($this->agent->mobile, 'sms.otp', ['otp' => $this->agent->otp]);
            // $sms->driver('sns')->send($this->agent->mobile, 'sms.otp', ['otp' => $this->agent->otp]);
        }
    }
}
