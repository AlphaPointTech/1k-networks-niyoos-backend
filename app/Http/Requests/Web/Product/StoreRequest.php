<?php

namespace App\Http\Requests\Web\Product;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Gate;


class StoreRequest extends Request
{
    public function authorize()
    {
        return Gate::allows('create-product');
    }

    public function rules()
    {
        return [
            'chain_id' => 'required|exists:chains,id',
            'name' => 'required',
            'brand_id' => 'required|exists:brands,id',
            'category_id' => 'required|exists:categories,id',
            'price'=> 'required|numeric|lte:mrp|min:1',
            'mrp'=> 'required|numeric|min:1',
            'uom' => 'required',
            'hsn_sac_code'=> 'required',
            'tax_group_id' => 'required|exists,tax_groups, id',
            'status' => 'required|boolean',
            'stores.*.id' => 'exists:stores,id',
            'stores.*.price' => 'nullable|numeric|lte:mrp|min:1',
            'stores.*.stock_alert_threshold' => 'nullable|numeric|min:1'
        ];
    }
}
