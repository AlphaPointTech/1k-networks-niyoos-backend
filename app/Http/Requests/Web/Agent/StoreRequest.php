<?php

namespace App\Http\Requests\Web\Agent;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Gate;

class StoreRequest extends Request
{
    public function authorize()
    {
        return Gate::allows('create-agent');
    }

    public function rules()
    {
        return [
            'name' => 'required',
            'email' => 'required|email',
            'mobile' => 'required',
            'type' => 'required',
            'status' => 'required|boolean',
        ];
    }
}
