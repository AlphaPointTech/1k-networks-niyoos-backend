<?php

namespace App\Http\Requests\Web\Store;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class StoreRequest extends Request
{
    public function authorize()
    {
        return Gate::allows('create-store');
    }

    public function rules()
    {
        return [
            'name' => 'required',
            'city' =>'required',
            'pincode' => 'required|numeric',
            'state' => 'required',
            'status' => 'required|boolean',
            'longitude' => 'required',
            'latitude' => 'required',
            'branding' => 'required',
            'max_delivery_limit' => 'required_if:delivery_enabled,1',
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
