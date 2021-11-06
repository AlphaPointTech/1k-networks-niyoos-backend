<?php

namespace App\Http\Requests\Web\Tag;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Gate;

class ViewRequest extends Request
{
    public function authorize()
    {
        return Gate::allows('view-product-tag');
    }

    public function rules()
    {
        return [

        ];
    }
}