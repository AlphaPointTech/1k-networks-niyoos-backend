<?php

namespace App\Modules\Brainiac\Processors;

use App\Models\Rule;

abstract class Processor
{
    public function execute()
    {
        $rules = $this->getRules();
        $this->apply($rules);
    }

    abstract protected function getType();

    protected function getRules()
    {
        $rulesQuery = Rule::isActive()->where('type', $this->getType())
            ->with('actions.product', 'expressions')->orderBy('position', 'asc');

        $this->setQuery($rulesQuery);
        $this->setCondition($rulesQuery);

        $rules = $rulesQuery->get();

        return $rules;
    }

    protected function setQuery($baseRulesQuery)
    {
    }

    abstract protected function setCondition($conditionQuery);

    abstract protected function apply($rules);
}
