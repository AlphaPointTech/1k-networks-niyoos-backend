<?php

namespace App\Http\Requests\Api\V1\Email;

use App\Http\Requests\Request;

class SendPartnerEmailRequest extends Request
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
            'state' => 'required',
            'pincode' => 'required',
            'address' => 'required',
            'monthly_sale' => 'required',
        ];
    }
}
