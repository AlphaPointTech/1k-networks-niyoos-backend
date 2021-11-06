<?php

namespace App\Http\Requests\Web\Tag;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Gate;

class StoreRequest extends Request
{
    public function authorize()
    {
        return Gate::allows('create-product-tag');
    }

    public function rules()
    {
        return [
            'name' => 'required',
            'status' =>'required',
        ];
    }
}
