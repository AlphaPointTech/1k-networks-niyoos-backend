<?php

namespace App\Http\Resources\Api\Ticket\V1;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class AttachmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $path = "media/supportmessages/$this->support_message_remark_id/$this->file";
        return [
            'id' => $this->id,
            'url' => config('app.url').Storage::url($path)
        ];
    }
}
