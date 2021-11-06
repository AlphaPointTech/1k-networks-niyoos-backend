<?php

namespace App\Http\Requests\Web\Tag;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Gate;

class UpdateRequest extends Request
{
    public function authorize()
    {
        return Gate::allows('update-product-tag');
    }

    public function rules()
    {
        return [
            'id' => 'required',
            'name' => 'required',
            'status' =>'required',
        ];
    }
}
