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
        ];
    }
}
