<?php

namespace App\Listeners;
use App\Events\ReferralCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Models\Referral;
use App\Jobs\Sms\SendReferralCompletionSms;
use App\Jobs\ReferralPointsJob;

class AfterReferralCreated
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
     * @param  ReferralCreated  $event
     * @return void
     */
    public function handle(ReferralCreated $event)
    {
        $referral =  $event->getReferral();
        ReferralPointsJob::dispatchNow($referral);
        SendReferralCompletionSms::dispatch($referral);
    }
}
