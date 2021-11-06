<?php

namespace App\Jobs\Sms;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Referral;
use Illuminate\Support\Facades\App;
use App\Helpers\Sms\Sms;


class SendReferralCompletionSms implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $referral;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Referral $referral)
    {
        $this->referral = $referral;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $mobile = $this->referral->referrer->mobile;
        $name = $this->referral->referee->first_name;
        $sms = new Sms();
        $sms->driver('gupshup_txn')->send($mobile, 'sms.referral_complete', ['name' => $name]);
    }
}
