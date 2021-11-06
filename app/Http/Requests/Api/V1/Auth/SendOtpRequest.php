<?php

namespace App\Http\Requests\Api\V1\Auth;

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
            'mobile' => 'required|exists:pos_users,mobile',
        ];
    }
}
