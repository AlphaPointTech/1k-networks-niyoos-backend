<?php

namespace App\Services\FluidOrder\Dtos;

use Illuminate\Http\Request;

class PaymentsDto
{
    public float $cash;
    public float $points;
    public float $online;

    public static function fromCustomer(Request $request)
    {
        $payments = new self;
        $payments->cash = $request->payments['cash'] ?? 0;
        $payments->points = $request->payments['points'] ?? 0;
        $payments->online = $request->payments['online'] ?? 0;
        return $payments;
    }
}
