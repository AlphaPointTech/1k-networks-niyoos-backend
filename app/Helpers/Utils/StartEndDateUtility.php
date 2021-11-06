<?php


namespace App\Helpers\Utils;


use Carbon\Carbon;

class StartEndDateUtility
{
    public static function getFormattedStartDate($date, $format = 'Y-m-d 00:00:00')
    {
        if (!empty($date)) {
            $startDate = Carbon::parse($date)->format($format);
        } else {
            $startDate = Carbon::today()->format($format);
        }

        return $startDate;
    }

    public static function getFormattedEndDate($date, $format = 'Y-m-d 23:59:59')
    {
        if (!empty($date)) {
            $endDate = Carbon::parse($date)->format($format);
        } else {
            $endDate = Carbon::today()->format($format);
        }

        return $endDate;
    }
}
