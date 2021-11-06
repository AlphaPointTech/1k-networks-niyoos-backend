<?php

namespace App\Http\Requests\Web\Store;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Gate;

class UpdateRequest extends Request
{
    public function authorize()
    {
        return Gate::allows('update-store');
    }

    public function rules()
    {
        return [
            'id' => 'required',
            'name' => 'required',
            'city' =>'required',
            'pincode' => 'required|numeric',
            'state' => 'required',
            'status' => 'required|boolean',
            'longitude' => 'required',
            'latitude' => 'required',
            'branding' => 'required',
            'max_delivery_distance' => 'required_if:delivery_enabled,1'
        ];
    }
}
