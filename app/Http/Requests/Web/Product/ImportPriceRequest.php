<?php

namespace App\Http\Requests\Web\Product;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Gate;

class ImportPriceRequest extends Request
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'nt_product_id' =>'required|exists:product_vendor,vendor_product_identifier',
            'price' => 'required|numeric',
            'store_id'=> 'nullable|exists:stores,id',
            'fast_sale' => 'nullable|boolean',
        ];
    }
}
