<?php

namespace App\Http\Controllers\Api\Customer\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Customer\V1\Ticket\CreateRequest;
use App\Http\Resources\Api\Customer\V1\TicketResource;
use App\Services\TicketService;
use Illuminate\Support\Facades\Auth;


class TicketController extends Controller
{
    public function new(CreateRequest $request, TicketService $service)
    {
    	$customer = Auth::guard('customer')->user();
        $ticket = $service->create($request, $customer);
         $ticket->load('store');
        return new TicketResource($ticket);
    }
}
