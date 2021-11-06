<?php

namespace App\Http\Requests\Api\Client\V1;

use App\Http\Requests\Request;

class NiyotailInventoryUpdateRequest extends Request
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'store_id' => 'required|exists:stores,branding',
            // 'products.product_id' => 'required|exists:product_vendor,vendor_product_identifier',
            // 'products.quantity' => 'required|numeric',
            'order_id' => 'required',
            'shipment_id' => 'required'
        ];
    }
}
