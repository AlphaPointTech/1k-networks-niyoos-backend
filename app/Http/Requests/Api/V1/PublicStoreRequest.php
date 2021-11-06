<?php

namespace App\Http\Requests\Api\V1;

use App\Http\Requests\Request;

class PublicStoreRequest extends Request
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'per_page' => 'numeric|max:500',
        ];
    }
}
