<?php

namespace App\Http\Requests\Api\Customer\V1\AppComponent;

use Illuminate\Foundation\Http\FormRequest;

class ImageCreateRequest extends FormRequest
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
            'image' => 'required|image|dimensions:min_width=100,min_height=100,max_width=2000,max_height=2000',
            'locale' => 'required|exists:languages,iso2',
            'type' => 'nullable|string' // background, header
        ];
    }
}
