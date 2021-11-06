<?php

namespace App\Services;

use App\Jobs\Sms\Ticket\SendNewTicketSms;
use App\Models\Customer;
use App\Models\Ticket;
use App\Models\TicketImage;
use App\Models\TicketRemarks;
use Auth;
use Illuminate\Http\Request;

class TicketService extends Service
{
    public function create(Request $request, Customer $customer): Ticket
    {
        $ticket = new Ticket();
        $ticket->customer_id = $customer->id;
        $ticket->store_id = $request->store_id;
        $ticket->subject = $request->subject;
        $ticket->description = $request->description;
        $ticket->status = Ticket::STATUS_OPEN;
        $ticket->save();
        if ($request->hasFile('images')) {
            $this->addImages($request, $ticket);
        }
        SendNewTicketSms::dispatch($ticket);
        return $ticket;
    }

    private function addImages(Request $request, Ticket $ticket)
    {
        $images = collect([]);
        foreach ($request->images as $image) {
            $ticketImage = new TicketImage();
            $ticketImage->ticket_id = $ticket->id;
            $ticketImage->image = basename($image->store("media/tickets/$ticket->id", 'public'));
            $images->push($ticketImage);
        }
        $ticket->images()->saveMany($images);
    }

    public function addRemark($id, Request $request)
    {
        $ticket = Ticket::findOrFail($id);
        $ticket->status = $request->status;
        $ticket->update();

        if (!empty ($request->remark)) {
            $remark = new TicketRemarks();
            $remark->ticket_id = $ticket->id;
            $remark->remark = $request->remark;
            $remark->user_id = Auth::id();
            $remark->save();
        }

        return $ticket;
    }
}
