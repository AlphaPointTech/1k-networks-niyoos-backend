<?php

namespace App\Http\Requests\Api\Customer\V1\Auth;

use App\Http\Requests\Request;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class LoginRequest extends Request
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'mobile' => 'required|digits:10',
            'otp' => 'required|digits:6'
        ];
    }

    /**
     * Handle a failed validation attempt.
     *
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */

    public function failedValidation(Validator $validator)
    {
        $errors = $validator->errors();
        $message = null;
        $errorArray = json_decode($errors,1);
        foreach ($errorArray as $key => $error) {
            $message .= ' '.$error[0].'!';
        }
        throw new HttpResponseException(response()->json(['error' => $errors, 'message' => $message], 422));
    }
}
