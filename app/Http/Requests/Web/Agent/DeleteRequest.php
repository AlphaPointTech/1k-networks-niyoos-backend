<?php

namespace App\Http\Requests\Web\Agent;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Gate;

class DeleteRequest extends Request
{
    public function authorize()
    {
        return Gate::allows('delete-agent');
    }

    public function rules()
    {
        return [
            'id' => "required|exists:users,id",
        ];
    }
}
