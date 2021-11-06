<?php

namespace App\Http\Requests\Api\V1;

use App\Http\Requests\Request;
use App\Rules\Timestamp;

class DashboardRequest extends Request
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            // temp commented for version update
            // 'fromDate' => 'required',
            // 'toDate' =>  'required',
        ];
    }
}
