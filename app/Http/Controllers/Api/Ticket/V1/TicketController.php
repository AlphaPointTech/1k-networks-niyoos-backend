<?php

namespace App\Http\Controllers\Api\Ticket\V1;

use App\Exceptions\ServiceException;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\Ticket\V1\SupportMessageResource;
use App\Models\SupportMessage;
use App\Models\SupportMessageRemark;
use App\Services\SupportMessage\SupportMessageService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function create(Request $request, SupportMessageService $service)
    {
        $message = $service->create($request);
        return new SupportMessageResource($message);
    }

    public function index(Request $request, SupportMessageService $service)
    {
        $tickets = $this->applyFilters($request);
        return SupportMessageResource::collection($tickets);
    }

    private function applyFilters(Request $request): LengthAwarePaginator
    {
        $tickets = (new SupportMessage())->newQuery();
        $sortBy = "DESC";

        if ($request->has('status') && $request->status !== "all") {
            $tickets->where('status', $request->status);
        }

        if ($request->has('priority') && $request->priority !== "none") {
            $tickets->where('priority', $request->priority);
        }

        if ($request->has('sort_by')) {
            $sortBy = "ASC";
        }
        return $tickets->orderBy('created_at', $sortBy)->paginate(30);
    }

    public function updateStatus(Request $request, SupportMessageService $service)
    {
        try {
            $supportMessage = $service->updateStatus($request);
        } catch (ServiceException $exception) {
            return response()->json(['error' => $exception->getMessage()], 422);
        }
        return new SupportMessageResource($supportMessage);
    }

    public function addRemark(Request $request, SupportMessageService $service)
    {
        $supportMessage = SupportMessage::find($request->id);
        $remark = $service->addRemark($request, $supportMessage);
        return new SupportMessageResource($remark->supportMessage);
    }

    public function assignCustomer(Request $request, SupportMessageService $service)
    {
        $supportMessage = SupportMessage::find($request->id);
        $supportMessage = $service->assignCustomer($request->customer_id, $supportMessage);
        return new SupportMessageResource($supportMessage);
    }

    public function assignStore(Request $request, SupportMessageService $service)
    {
        $supportMessage = SupportMessage::find($request->id);
        $supportMessage = $service->assignStore($request->store_id, $supportMessage);
        return new SupportMessageResource($supportMessage);
    }

    public function addAttachments(Request $request, SupportMessageService $service)
    {
        $remark = SupportMessageRemark::find($request->id);
        if (empty($remark)) {
            return response()->json(['error' => 'Invalid Remark!']);
        }
        $remark = $service->addFiles($request, $remark);
        return new SupportMessageResource($remark->supportMessage);
    }

    public function changePriority(Request $request, SupportMessageService $service)
    {
        $supportMessage = SupportMessage::find($request->id);
        if (empty($supportMessage)) {
            return response()->json(['error' => 'Invalid Support Message']);
        }
        $supportMessage = $service->changePriority($request, $supportMessage);
        return new SupportMessageResource($supportMessage);
    }

    public function assignTicket(Request $request, SupportMessageService $service)
    {
        $supportMessage = SupportMessage::find($request->id);
        if (empty($supportMessage)) {
            return response()->json(['error' => 'Invalid Support Message']);
        }
        $supportMessage = $service->assignTicket($request, $supportMessage);
        return new SupportMessageResource($supportMessage);
    }

    public function getConfigurations()
    {
        return response(['priorities' => array_values(SupportMessage::getConstants('PRIORITY')), 'status' => array_values(SupportMessage::getConstants('STATUS'))]);
    }
}
