<?php

namespace App\Http\Requests\Api\Customer\V1;

use App\Http\Requests\Request;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreLeadGenerationRequest extends Request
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
            'name' => 'required',
            'mobile' => 'required',
            'existing_store' => 'required|in:true,false',
            'store_name' => 'required_if:existing_store,true',
            'store_size' => 'required_if:existing_store,true',
            'store_address' => 'required_if:existing_store,true',
            'home_address' => 'required_if:existing_store,false',
            'location' => 'required',
        ];
    }
    public function failedValidation(Validator $validator)
    {
        $errors = $validator->errors();
        throw new HttpResponseException(response()->json($errors, 422));
    }
}
