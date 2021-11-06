<?php

namespace App\Http\Requests\Web\Tag;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Gate;

class ImportRequest extends Request
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'tag_id' => 'required|exists:tags,id',
            'product_id' =>'required|exists:products,id',
        ];
    }
}
