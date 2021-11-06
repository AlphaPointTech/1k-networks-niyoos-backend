<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Grids\TicketGrid;
use App\Models\Customer;
use App\Models\Ticket;
use App\Services\TicketService;

class TicketController extends Controller
{
    public function index (Request $request) {
        $grid = TicketGrid::get();

        if ($request->ajax()) {
            return $grid;
        }

        return view('web.tickets.grid', [
            'grid' => $grid
        ]);
    }

    public function form (Request $request) {
        $statuses = [Ticket::STATUS_HOLD, Ticket::STATUS_OPEN, Ticket::STATUS_PENDING, Ticket::STATUS_RESOLVED, Ticket::STATUS_CLOSED];

        if (!empty ($request->id)) {
            $ticket = Ticket::where('id', $request->id)->with('customer', 'store', 'remarks')->first();
            return view('web.tickets.form')->with(compact('ticket', 'statuses'));
        }

        return view('web.ticket.form')->with(compact('statuses'));
    }

    public function store (Request $request, TicketService $service) {
        $customer = Customer::where('id', $request->customer_id)->first();
        $ticket = $service->create($request, $customer);
        $ticket['message'] = "Ticket Created!";

        return response()->json($ticket);
    }

    public function edit ($id, Request $request, TicketService $service) {
        $ticket = $service->addRemark($id, $request);
        $ticket['message'] = "Success!";

        return response()->json($ticket);
    }
}
