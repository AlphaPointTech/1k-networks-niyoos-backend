<?php

namespace App\Http\Requests\Api\Customer\V1\AppComponent;

use Illuminate\Foundation\Http\FormRequest;

class ComponentCreateRequest extends FormRequest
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
            'name' => 'nullable|string',
            'type' => 'required|in:grid,hscroll',
            'page' => 'required|in:home,offers',
            'rows' => 'nullable|numeric',
            'columns' => 'nullable|numeric',
            'order' => 'nullable|numeric',
            'store_id' => 'nullable|numeric',
            'active' => 'required|in:0,1',
            'valid_from' => 'nullable|date',
            'valid_to' => 'nullable|date',
        ];
    }
}
