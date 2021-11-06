<?php

namespace App\Services\SupportMessage;

use App\Events\Ticket\TicketCreated;
use App\Events\Ticket\TicketUpdated;
use App\Exceptions\ServiceException;
use App\Models\SupportMessage;
use App\Services\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class SupportMessageService extends Service
{
    use RemarkService;

    public function create(Request $request): SupportMessage
    {
        return DB::transaction(function () use ($request) {

            $supportMessage = new SupportMessage();
            $supportMessage->created_by_id = $request->created_by_id;
            $supportMessage->created_by_type = $request->created_by_type;
            $supportMessage->title = $request->title;
            $supportMessage->status = SupportMessage::STATUS_OPEN;
            $supportMessage->priority = $request->priority;
            $supportMessage->save();
            $remark = $this->addRemark($request, $supportMessage);

            if ($request->has('attachments')) {
                $this->addFiles($request, $remark);
            }

            if ($request->has('customer_id')) {
                $this->assignCustomer($request->customer_id, $supportMessage);
            }

            if ($request->has('store_id')) {
                $this->assignStore($request->store_id, $supportMessage);
            }
            //event(new TicketCreated($supportMessage));
            return $supportMessage;
        });
    }

    public function assignCustomer($customerId, SupportMessage $supportMessage)
    {
        $supportMessage->customer_id = $customerId;
        $supportMessage->save();
        //event(new TicketUpdated($supportMessage));
        return $supportMessage;
    }

    public function assignStore($storeId, SupportMessage $supportMessage)
    {
        $supportMessage->store_id = $storeId;
        $supportMessage->save();
//        event(new TicketUpdated($supportMessage));
        return $supportMessage;
    }

    public function updateStatus(Request $request)
    {
        $supportMessage = SupportMessage::find($request->id);
        if (empty($supportMessage)) {
            throw new ServiceException('Invalid Support Message');
        }
        $supportMessage->status = $request->status;
        $supportMessage->save();
        //event(new TicketUpdated($supportMessage));
        return $supportMessage;
    }

    public function changePriority(Request $request, SupportMessage $supportMessage)
    {
        $supportMessage->priority = $request->priority;
        $supportMessage->save();
        //event(new TicketUpdated($supportMessage));
        return $supportMessage;
    }

    public function assignTicket(Request $request, SupportMessage $supportMessage)
    {
        $supportMessage->assigned_to = $request->assigned_to;
        $supportMessage->save();
        //event(new TicketUpdated($supportMessage));
        return $supportMessage;
    }
}
