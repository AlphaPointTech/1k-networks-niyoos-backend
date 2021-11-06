<?php

namespace App\Http\Resources\Api\Ticket\V1;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class SupportMessageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'status' => ucwords($this->status),
            'priority' => ucwords($this->priority),
            'created_at' => Carbon::parse($this->created_at)->toFormattedDateString(),
            'created_by' => $this->createdBy->name,
            'customer' => !empty($this->customer) ? new CustomerResource($this->customer) : null,
            'store' => !empty($this->store) ? new StoreResource($this->store) : null,
            'assigned_to' => !empty($this->assigned_to) ? new UserResource($this->assignedTo) : null,
            'remarks' => RemarkResource::collection($this->remarks)
        ];
    }
}
