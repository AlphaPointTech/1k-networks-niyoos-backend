<?php

namespace App\Http\Requests\Api\Customer\V1;

use App\Http\Requests\Request;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class CustomerRequest extends Request
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
                'first_name'    =>  'sometimes|alpha|max:64',
                'last_name'     =>  'nullable|alpha|max:64',
                'email'         =>  'nullable|email',
                'age'           =>  'sometimes|required',
                // 'gender'        =>  'sometimes|required|string|in:Male,Female,Others',
                'address'       =>  'sometimes|json',
                'verified'      =>  'sometimes|required|in:false,true',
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
