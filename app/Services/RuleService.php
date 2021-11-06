<?php

namespace App\Services;

use App\Models\Action;
use App\Models\Coupon;
use DateTime;
use App\Models\Rule;
use App\Models\Expression;
use Illuminate\Support\Facades\DB;

class RuleService extends Service
{
    public function create(array $data)
    {
        $rule = $this->map($data);
        $rule = $this->persist($rule);
        return $rule;
    }

    public function update(Rule $rule, array $data)
    {
        $rule = $this->map($data, $rule);
        $rule = $this->persist($rule);
        return $rule;
    }

    private function map(array $data, Rule $rule = null)
    {
        $rule = $rule ?? new Rule();
        $rule->start_at = (DateTime::createFromFormat('d M, Y h:i A', $data['start_at']))->format('Y-m-d H:i:s');
        $rule->end_at = empty($data['end_at']) ? null : (DateTime::createFromFormat('d M, Y h:i A', $data['end_at']))->format('Y-m-d H:i:s');
        if (!$rule->exists) {
            $rule->type = $data['type'];
            $rule->mode = $data['mode'];
            if ($rule->mode == Rule::MODE_COUPON && !empty($data['coupon'])) {
                $coupon = new Coupon();
                $coupon->code = $data['coupon'];
                $coupon->customer_id = null;
                $coupon->activates_at = $rule->start_at;
                $coupon->expires_at = $rule->end_at;
                $rule->setRelation('coupons', collect([$coupon]));
            }
        }
        $rule->name = $data['name'];
        $rule->description = $data['description'] ?? null;
        $rule->terms = $data['terms'] ?? null;
        $rule->position = $data['position'];
        $rule->stop = $data['stop'];
        $rule->status = $data['status'];

        if ($rule->type != Rule::TYPE_PRICING) {
            $rule->user_limit = $data['user_limit'];
            $rule->store_limit = $data['store_limit'];
            $rule->device_limit = $data['device_limit'];
            $rule->total_limit = $data['total_limit'];
        }

        $this->setActions($rule, $data['actions']);
        $this->setExpressions($rule, $data['expressions']);
        return $rule;
    }

    private function setActions(Rule $rule, array $actionsData)
    {
        $rule->setRelation('actions', collect([]));
        foreach ($actionsData as $data) {
            $productIds =  count($data['products'] ?? []) > 0 ? $data['products'] : [null];
            foreach ($productIds as $index => $productId) {
                $action = new Action();
                $action->type = $data['type'];
                $action->step = $data['step'] ?? 1;
                $action->quantity = $data['quantity'] ?? 1;
                $action->value = empty($data['value']) ? 0 : $data['value'];
                $action->max = $rule->type == Rule::TYPE_PRICING ? null : $data['max'];
                $action->product_id = $productId ?? null;
                $action->priority = $index;
                $action->stop = true;
                $rule->actions->push($action);
            }
        }
    }

    private function setExpressions(Rule $rule, array $expressionsData)
    {
        $rule->setRelation('expressions', collect([]));
        foreach ($expressionsData as $expressionData) {
            $values = $expressionData['values'] ?? [$expressionData['min_value']];
            foreach ($values as $value) {
                $expression = new Expression();
                $expression->name = $expressionData['name'];
                $expression->operator = $expressionData['operator'];
                $expression->value = $value;
                $expression->max_value = $expressionData['max_value'] ?? null;
                $rule->expressions->push($expression);
            }
        }
    }

    private function persist(Rule $rule)
    {
        DB::transaction(function () use ($rule) {
            $rule->save();
            Expression::where('rule_id', $rule->id)->delete();
            Action::where('rule_id', $rule->id)->delete();
            $rule->expressions()->saveMany($rule->expressions);
            $rule->actions()->saveMany($rule->actions);
            $rule->coupons()->saveMany($rule->coupons);
            return $rule;
        });
        $rule->refresh();
        return $rule;
    }
}
