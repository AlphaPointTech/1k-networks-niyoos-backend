<?php

namespace App\Http\Requests\Api\Customer\V1;

use App\Http\Requests\Request;
use App\Models\Store;

class CouponRequest extends Request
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
            'store_id' => 'required|exists:' . (new Store())->getTable() . ',id',
        ];
    }
}
