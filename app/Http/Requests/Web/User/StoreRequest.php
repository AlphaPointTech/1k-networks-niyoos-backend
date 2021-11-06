<?php

namespace App\Http\Requests\Web\User;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Gate;

class StoreRequest extends Request
{
    public function authorize()
    {
        return Gate::allows('create-user');
    }

    public function rules()
    {
        return [
            'chain_id' => 'required|exists:chains,id',
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:3',
            'status' => 'required|boolean',
            'roles' => "required|array",
            'stores' => 'array',
        ];
    }
}
