<?php

namespace App\Http\Requests\Api\V1\Email;

use App\Http\Requests\Request;

class SendContactEmailRequest extends Request
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'email' => 'required',
            'name' => 'required',
            'mobile' => 'required',
            'message' => 'required',
        ];
    }
}
