<?php

namespace App\Http\Requests\Web\Inventory;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Gate;

class CreateRequest extends Request
{
    public function authorize()
    {
        return Gate::allows('create-inventory');
    }

    public function rules()
    {
        return [
            'nt_product_id' => 'required',
            'store_id' => 'required',
            'batch_number' => 'required',
            'quantity' => 'required|numeric',
            'status' => 'required|numeric'
        ];
    }
}
