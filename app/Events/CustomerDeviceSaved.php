<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CustomerDeviceSaved
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    private $fcmToken;

    /**
     * Create a new event instance.
     *
     * @param $fcmToken
     */
    public function __construct($fcmToken)
    {
        $this->fcmToken = $fcmToken;
    }

    public function getFcmToken()
    {
        return $this->fcmToken;
    }
}
