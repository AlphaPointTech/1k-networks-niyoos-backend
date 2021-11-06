<?php

namespace App\Importers\Excel;

use App\Exceptions\ServiceException;
use App\Importers\Excel\Importer;
use App\Models\Action;
use App\Models\Expression;
use App\Models\Rule;
use App\Services\RuleService;
use DateTime;

class RulesImporter extends Importer
{
    protected function onLoaded()
    {
        $rows = $this->rows->first();
        foreach ($rows as $row) {
            $data = $row->toArray();
            if ($this->validate($data)) {
                try {
                    $ruleData = $this->map($data);
                    $ruleService = new RuleService();
                    $ruleService->create($ruleData);
                } catch (ServiceException $exception) {
                    $data['error'] = $exception->getMessage();
                    $this->addOutputRow($data);
                }
            }
        }
    }

    protected function rules()
    {
        return [
            'name' => 'required',
            'status' => 'required|boolean',
            'start_at' => 'required|date_format:Y-m-d H:i:s',
            'end_at' => 'required|date_format:Y-m-d H:i:s',
            'new_price' => 'numeric|nullable|required_without_all:margin_flat,margin_percentage',
            'margin_flat' => 'numeric|nullable|required_without_all:new_price,margin_percentage',
            'margin_percentage' => 'numeric|nullable|required_without_all:new_price,margin_flat',
        ];
    }

    private function map(array $data)
    {
        $expressions = [];
        $expressions = array_merge($expressions, $this->getExpressions(Expression::NAME_MEDIUM, $data));
        $expressions = array_merge($expressions, $this->getExpressions(Expression::NAME_PRODUCT, $data));
        $expressions = array_merge($expressions, $this->getExpressions(Expression::NAME_GROUP, $data));
        $expressions = array_merge($expressions, $this->getExpressions(Expression::NAME_CATEGORY, $data));
        $expressions = array_merge($expressions, $this->getExpressions(Expression::NAME_BRAND, $data));
        $expressions = array_merge($expressions, $this->getExpressions(Expression::NAME_TAG, $data));

        if (!empty($data[Action::TYPE_NEW_PRICE])) {
            $action = [
                'type' => Action::TYPE_NEW_PRICE,
                'value' => $data[Action::TYPE_NEW_PRICE]
            ];
        } else if (!empty($data[Action::TYPE_MARGIN_FLAT])) {
            $action = [
                'type' => Action::TYPE_MARGIN_FLAT,
                'value' => $data[Action::TYPE_MARGIN_FLAT]
            ];
        } else if (!empty($data[Action::TYPE_MARGIN_PERCENTAGE])) {
            $action = [
                'type' => Action::TYPE_MARGIN_PERCENTAGE,
                'value' => $data[Action::TYPE_MARGIN_PERCENTAGE]
            ];
        }

        $ruleData = [
            'type' => Rule::TYPE_PRICING,
            'mode' => Rule::MODE_AUTO,
            'name' => $data['name'],
            'status' => $data['status'],
            'start_at' => (DateTime::createFromFormat('Y-m-d H:i:s', $data['start_at']))->format('d M, Y h:i A'),
            'end_at' => (DateTime::createFromFormat('Y-m-d H:i:s', $data['end_at']))->format('d M, Y h:i A'),
            'position' => 0,
            'stop' => 1,
            'terms' => '',
            'expressions' => $expressions,
            'actions' => [$action]
        ];
        return $ruleData;
    }

    private function getExpressions(string $name, array $data)
    {
        $expressions = [];
        if (!empty($data[$name])) {
            $expressions[] = [
                'name' => $name,
                'operator' => Expression::OPERATOR_EQUAL,
                'values' => explode(",", $data[$name])
            ];
        }
        return $expressions;
    }
}
