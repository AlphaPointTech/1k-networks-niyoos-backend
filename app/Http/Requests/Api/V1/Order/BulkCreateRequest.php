<?php

namespace App\Http\Requests\Api\V1\Order;

use App\Http\Requests\Request;
use App\Models\Order;

class BulkCreateRequest extends Request
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'orders' => 'required|array',
            //order
            'orders.*.items' => 'required|array',
            'orders.*.payments' => 'required_if:orders.*.status,' . Order::STATUS_FULFILLED . '|array',
            'orders.*.id' => 'required | uuid',
            'orders.*.ref_id' => 'required',
            'orders.*.receipt_number' => 'required_if:orders.*.status,' . Order::STATUS_FULFILLED . '|numeric|nullable',
            'orders.*.invoice_number' => 'required_if:orders.*.status,' . Order::STATUS_FULFILLED,
            'orders.*.subtotal' => 'required|numeric',
            'orders.*.tax' => 'required|numeric',
            'orders.*.rounded' => 'required|numeric',
            'orders.*.total' => 'required|numeric',
            //payments
            'orders.*.payments.*.transaction_id' => 'string|nullable',
            'orders.*.payments.*.method' => 'required',
            'orders.*.payments.*.value' => 'required|numeric',
            //item
            'orders.*.items.*.id' => 'required|uuid',
            'orders.*.items.*.product' => 'required|array',
            'orders.*.items.*.discounts' => 'array',
            'orders.*.items.*.taxes' => 'array',
            'orders.*.items.*.quantity' => 'required|numeric',
            'orders.*.items.*.subtotal' => 'required|numeric',
            'orders.*.items.*.tax' => 'required|numeric',
            'orders.*.items.*.total' => 'required|numeric',
            //item taxes
            'orders.*.items.*.taxes.*.name' => 'required',
            // 'orders.*.items.*.taxes.*.value' => 'required|numeric',
            'orders.*.items.*.taxes.*.percentage' => 'required|numeric',
            //item discounts
            'orders.*.items.*.discounts.*.discount' => 'required',
            'orders.*.items.*.discounts.*.rule.*.id' => 'nullable|exits:rules,id',
        ];
    }
}
