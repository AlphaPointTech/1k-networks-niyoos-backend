<?php

namespace App\Http\Requests\Api\Customer\V1;

use App\Http\Requests\Request;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class OrderRequest extends Request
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
            'reference_id'  =>  'required|integer',
            'store_id'      =>  'required|integer',
            'customer_id'   =>  'required|integer',
            'subtotal'      =>  'required|numeric',
            'tax'           =>  'required|numeric',
            'discount'      =>  'required|numeric',
            'total'         =>  'required|numeric',
            'created_by'    =>  'required|integer',
            'status'        =>  'required|in:0,1',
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
        throw new HttpResponseException(response()->json($errors, 422));
    }
}
