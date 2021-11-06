<?php

namespace App\Http\Requests\Web\Agent;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Gate;

class UpdateRequest extends Request
{
    public function authorize()
    {
        return Gate::allows('update-agent');
    }

    public function rules()
    {
        return [
            'id' => "required|exists:users,id",
            'name' => 'required',
            'email' => 'required|email',
            'mobile' => 'required',
            'type' => 'required',
            'status' => 'required|boolean',
        ];
    }
}
