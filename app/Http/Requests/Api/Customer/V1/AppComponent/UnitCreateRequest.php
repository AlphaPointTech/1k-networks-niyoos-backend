<?php

namespace App\Http\Requests\Api\Customer\V1\AppComponent;

use Illuminate\Foundation\Http\FormRequest;

class UnitCreateRequest extends FormRequest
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
            'component_id' => 'required|exists:app_components,id',
            'type' => 'nullable|string',
            'order' => 'nullable|numeric',
            'store_id' => 'nullable|exists:stores,id',
            'active' => 'required|in:0,1',
        ];
    }
}
