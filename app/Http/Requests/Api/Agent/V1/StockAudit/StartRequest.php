<?php

namespace App\Http\Requests\Api\Agent\V1\StockAudit;
use App\Http\Requests\Request;
use Illuminate\Validation\Rule;

class StartRequest extends Request
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'store_id' => ['required',
                Rule::exists('stores','id')->where(function ($query) {
                    return $query->where('status', 1);
                }),
            ],
        ];
    }
}
