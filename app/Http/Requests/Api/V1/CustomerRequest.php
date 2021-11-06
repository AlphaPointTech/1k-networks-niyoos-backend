<?php

namespace App\Http\Requests\Api\V1;

use App\Http\Requests\Request;

class CustomerRequest extends Request
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'mobile' => 'required|string|max:13',
        ];
    }
}
