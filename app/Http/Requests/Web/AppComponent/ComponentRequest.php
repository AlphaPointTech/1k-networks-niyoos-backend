<?php

namespace App\Http\Requests\Web\AppComponent;

use App\Http\Requests\Request;

class ComponentRequest extends Request
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string',
            'type' => 'required|string',
            'page' => 'required|string',
            'rows' => 'required|numeric',
            'columns' => 'required|numeric',
            'order' => 'required|numeric',
            'store_id' => 'nullable',
            'active' => 'nullable|in:1,0',
            'valid_from' => 'nullable',
            'valid_to' => 'nullable',
        ];
    }
}
