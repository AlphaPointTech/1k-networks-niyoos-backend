<?php

namespace App\Http\Requests\Web\User;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Gate;

class UpdateRequest extends Request
{
    public function authorize()
    {
        return Gate::allows('update-user');
    }

    public function rules()
    {
        return [
            'id' => "required|exists:users,id",
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'nullable|min:3',
            'status' => 'required|boolean',
            'roles' => "required|array",
            'stores' => 'array',
        ];
    }
}
