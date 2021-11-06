<?php

namespace App\Http\Requests\Web\PosUser;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Gate;

class UpdateRequest extends Request
{
    public function authorize()
    {
        return Gate::allows('update-pos-user');
    }

    public function rules()
    {
        return [
            'id' => "required|exists:pos_users,id",
            'name' => 'required',
            // 'email' => 'email',
            'mobile' => 'required',
            'status' => 'required|boolean',
            'store_id' => 'int',
        ];
    }
}
