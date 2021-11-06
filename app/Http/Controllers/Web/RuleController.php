<?php

namespace App\Http\Controllers\Web;

use App\Models\Rule;
use App\Grids\RuleGrid;
use App\Services\RuleService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Rule\CreateRuleRequest;
use App\Http\Requests\Web\Rule\UpdateRuleRequest;
use App\Http\Requests\Web\Rule\ViewRuleRequest;

class RuleController extends Controller
{
    public function index(ViewRuleRequest $request)
    {
        $grid = RuleGrid::get();
        if ($request->ajax()) {
            return $grid;
        }
        return view('web.rule.index', ['grid' => $grid]);
    }

    public function detail($id, ViewRuleRequest $request)
    {
        $rule = Rule::with(['coupons', 'expressions.attribute', 'actions.product'])->find($id);
        abort_if(empty($rule), 404);
        $attributes = $rule->attributes;
        $products = $rule->actions->pluck('product')->filter();
        $action = $rule->actions->first();
        $action['products'] = $products;
        return view('web.rule.form', compact('rule', 'attributes', 'action'));
    }

    public function create(ViewRuleRequest $request)
    {
        return view('web.rule.form');
    }

    public function store(CreateRuleRequest $request, RuleService $ruleService)
    {
        $rule = $ruleService->create($request->all());
        return $rule;
    }

    public function update($id, UpdateRuleRequest $request, RuleService $ruleService)
    {
        $rule = Rule::find($id);
        abort_if(empty($rule), 404);
        $rule = $ruleService->update($rule, $request->all());
        return $rule;
    }
}
