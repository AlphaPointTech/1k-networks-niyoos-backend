<?php

namespace App\Http\Requests\Api\Customer\V1\Order;

use App\Http\Requests\Request;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;

use App\Models\Cart;

class CreateOrderRequest extends Request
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
            'delivery_mode' => 'required|in:0,1',
            'address_id' => 'required_if:delivery_mode,1'
        ];
    }

    public function withValidator(Validator $validator)
    {
      $customer = Auth::guard('customer')->user();
      $cart = Cart::ByCustomer($customer)->first();

      $validator->after(function ($validator) use ($cart) {
                      if (empty($cart)) {
                          $validator->errors()->add('Cart', 'Cart Empty');
                      }
                  });

      return $validator;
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
