<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class StoreResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $invoiceFormat = "1K-$this->id-<receipt_number>";

        return [
            'id' => $this->id,
            'name' => $this->name,
            'address' => $this->address,
            'city' => $this->city,
            'pincode' => $this->pincode,
            'state' => $this->state,
            'gstin' => $this->gstin,
            'mobile' => $this->mobile,
            'settings' => [
                'min_app_version' => floatval(env('MIN_POS_VERSION')),
                'latest_app_version' => floatval(env('LATEST_POS_VERSION')),
                'receipt_number' => $this->latestOrder->receipt_number ?? 10000,
                'invoice_format' => $invoiceFormat,
                'payment_methods' => ['cash', 'credit', 'upi', 'wallet'],
                'customer_validation' => 49,
                'wholesaling' => (bool) $this->storeParam->wholesaling,
                'manage_inventory' => false
            ]
        ];
    }
}
