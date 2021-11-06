<?php

namespace App\Http\Requests\Web\Importer;

use App\Http\Requests\Request;
use Illuminate\Support\Facades\Gate;

class CreateRequest extends Request
{
    public function authorize()
    {
        return Gate::allows('create-importer');
    }

    public function rules()
    {
        return [
            'type' => 'required',
            'file' => 'required|mimes:csv,txt|max:5120'
        ];
    }
}
