<?php

namespace App\Http\Requests\Api\V1\Order;

use App\Http\Requests\Request;
use App\Models\Order;

class CreateRequest extends Request
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'id' => 'required | uuid',
            'ref_id' => 'required',
            'receipt_number' => 'required_if:orders.*.status,' . Order::STATUS_FULFILLED . '|numeric|nullable',
            'invoice_number' => 'required_if:orders.*.status,' . Order::STATUS_FULFILLED,
            'items' => 'required|array',
            'payments' => 'required_if:status,' . Order::STATUS_FULFILLED . '|array',
            'subtotal' => 'required|numeric',
            'tax' => 'required|numeric',
            'rounded' => 'required|numeric',
            'total' => 'required|numeric',

            //payments
            //TODO:: validate from available payment methods
            'payments.*.method' => 'required',
            'payments.*.value' => 'required|numeric',

            //item
            'items.*.id' => 'required|uuid',
            'items.*.product' => 'required|array',
            'items.*.discounts' => 'array',
            'items.*.taxes' => 'array',
            'items.*.quantity' => 'required|numeric',
            'items.*.subtotal' => 'required|numeric',
            'items.*.tax' => 'required|numeric',
            'items.*.total' => 'required|numeric',

            //item taxes
            'items.*.taxes.*.name' => 'required',
            'items.*.taxes.*.value' => 'required|numeric',
            'items.*.taxes.*.percentage' => 'required|numeric',

            //item discounts
            'items.*.discounts.*.discount' => 'required',
            'items.*.discounts.*.rule.*.id' => 'nullable|exits:rules,id',
        ];
    }
}
