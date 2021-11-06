<?php

namespace App\Http\Resources\Api\Ticket\V1;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RemarkResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'created_by' => $this->createdBy->name,
            'remark' => $this->remark,
            'created_at' => Carbon::parse($this->created_at)->toFormattedDateString(),
            'attachments' => AttachmentResource::collection($this->attachments)
        ];
    }
}
