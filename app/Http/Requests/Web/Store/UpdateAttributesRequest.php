<?php

namespace App\Http\Requests\Web\Store;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAttributesRequest extends FormRequest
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
            'store_id' => 'required',
            'storeAttributes.*' => 'required',
            'storeAttributes.*.is_required' => 'required',
            'storeAttributes.*.value' => 'required_if:storeAttributes.*.is_required,1',
//            'storeAttributes.*.date_from' => 'required|date',
//            'storeAttributes.*.date_to' => 'required|date',
        ];
    }

    public function messages()
    {
        return [
            'storeAttributes.*.value.required_if' => 'Input Required',
            'storeAttributes.*.date_from.required' => 'Date from is required',
            'storeAttributes.*.date_to.required' => 'Date to is required'
        ];
    }
}
