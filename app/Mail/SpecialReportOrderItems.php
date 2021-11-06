<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SpecialReportOrderItems extends Mailable
{
    use Queueable, SerializesModels;

    private $date, $attachment;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($date, $attachment)
    {
        $this->date = $date;
        $this->attachment = $attachment;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.special-report-order-items', ["date"=>$this->date])
                    ->attach(storage_path("app/" . $this->attachment))
                    ->subject("Special Order Items Report");
    }
}
