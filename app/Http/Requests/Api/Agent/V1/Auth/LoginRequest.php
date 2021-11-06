<?php

namespace App\Http\Requests\Api\Agent\V1\Auth;

use App\Http\Requests\Request;

class LoginRequest extends Request
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'mobile' => 'required',
            'otp' => 'required'
        ];
    }
}
