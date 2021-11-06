<?php

namespace App\Http\Requests\Web\PosUser;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Gate;

class StoreRequest extends Request
{
    public function authorize()
    {
        return Gate::allows('create-pos-user');
    }

    public function rules()
    {
        return [
            'store_id' => 'required|exists:stores,id',
            'name' => 'required',
            // 'email' => 'sometimes|email',
            'mobile' => 'required',
            'status' => 'required|boolean',
        ];
    }
}
