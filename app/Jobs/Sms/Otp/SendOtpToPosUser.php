<?php

namespace App\Jobs\Sms\Otp;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\PosUser;
use App\Helpers\Sms\Sms;
use Illuminate\Support\Facades\App;

class SendOtpToPosUser implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(PosUser $posUser)
    {
        $this->posUser = $posUser;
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
            $sms->driver('gupshup')->send($this->posUser->mobile, 'sms.otp', ['otp' => $this->posUser->otp]);
        }
    }
}
