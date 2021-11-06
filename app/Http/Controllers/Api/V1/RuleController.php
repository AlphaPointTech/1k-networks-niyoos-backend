<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Rule\RuleResource;
use App\Modules\Brainiac\RuleEngine;
use Illuminate\Http\Request;

class RuleController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->per_page ?? 50;
        $timestamp = $request->timestamp;
        $rules = RuleEngine::getPosValidRules($request->store_id, $perPage);
        return RuleResource::collection($rules);
    }
}
