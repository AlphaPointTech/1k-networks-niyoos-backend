<?php

namespace App\Http\Requests\Api\Agent\V1\Auth;

use App\Http\Requests\Request;

class SendOtpRequest extends Request
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'mobile' => 'required|exists:agents,mobile',
        ];
    }
}
