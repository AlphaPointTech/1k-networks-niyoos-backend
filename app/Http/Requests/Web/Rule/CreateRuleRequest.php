<?php


namespace App\Http\Requests\Web\Rule;


use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class CreateRuleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return Gate::allows('create-rule');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'type' => 'required|in:product,order,pricing',
            'mode' => 'required|in:auto,coupon',
            'name' => 'required',
            'position' => 'required|integer',
            'stop' => 'required|in:0,1',
            'status' => 'required|in:0,1',
            'start_at' => 'required|date_format:"d M, Y h:i A"',
            'end_at' => 'nullable|date_format:"d M, Y h:i A"|after:start_at',

            'user_limit' => 'nullable|integer|min:1',
            'device_limit' => 'nullable|integer|min:1',
            'store_limit' => 'nullable|integer|min:1',
            'total_limit' => 'nullable|integer|min:1',

            'actions' => 'required|array|min:1',
            'actions.*.type' => 'required',
            'actions.*.step' => 'nullable|numeric|min:1',
            'actions.*.quantity' => 'nullable|numeric|min:1',
            'actions.*.value' => 'nullable|between:0,99.99|min:1',
            'actions.*.max' => 'nullable|numeric|min:1',
            'actions.*.products' => 'array',

            'expressions' => 'required|array|min:1',
            'expressions.*.name' => 'required',
            'expressions.*.operator' => 'required',
            'expressions.*.values' => 'required_without:expressions.*.min_value|array|min:1',
            'expressions.*.min_value' => 'required_without:expressions.*.values|numeric',
            'expressions.*.max_value' => 'nullable|numeric',
        ];
    }
}
