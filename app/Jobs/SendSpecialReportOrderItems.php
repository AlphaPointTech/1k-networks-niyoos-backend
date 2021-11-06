<?php

namespace App\Jobs;

use App\Exports\ReportOrderItemExport;
use App\Mail\SpecialReportOrderItems;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel;

class SendSpecialReportOrderItems implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $date = Carbon::now()->setTimezone(config('app.timezone_local'))->subDays(1);

        $filename = "SpecialOrderItemsReport_" . $date->format('d-m-Y') . ".csv";

        Excel::store(new ReportOrderItemExport($date->copy()->startOfDay(), $date->copy()->endOfDay()), $filename);

        Mail::to('devesh@niyotail.com')->send(new SpecialReportOrderItems($date->format('d-m-Y'), $filename));

    }
}
