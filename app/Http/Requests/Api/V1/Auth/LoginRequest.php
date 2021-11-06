<?php

namespace App\Http\Requests\Api\V1\Auth;

use App\Http\Requests\Request;

class LoginRequest extends Request
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        //TODO:: add number of digits validation for otp & mobile number validation
        return [
            'mobile' => 'required',
            'otp' => 'required'
        ];
    }
}
