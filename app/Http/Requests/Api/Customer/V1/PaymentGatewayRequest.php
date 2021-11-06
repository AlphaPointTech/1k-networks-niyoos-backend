<?php

namespace App\Http\Requests\Api\Customer\V1;

use App\Http\Requests\Request;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class PaymentGatewayRequest extends Request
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
		if($this->isMethod('post'))
        {
            return [
						'razorpay_order_id'         =>  'required',
						'razorpay_payment_id'       =>  'required',
						'razorpay_signature'        =>  'required',
						'razorpay_id'        		=>  'sometimes|required',
						'cart_id'        			=>  'required_with:razorpay_id',
						'customer_id'        		=>  'required_with:razorpay_id',
						'store_id'        			=>  'required_with:razorpay_id',
						
            ];
		}
		
        return [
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
