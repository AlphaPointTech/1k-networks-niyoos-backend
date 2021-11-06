<?php


namespace App\Grids;

use App\Grids\Core\Grid;
use App\Models\Rule;

class RuleGrid extends BaseGrid
{
    protected function setGrid(Grid $grid)
    {
        $grid->setName("rules-grid");
        $grid->addColumn("id");
        $grid->addColumn("name")->setSearchFilter();
        $grid->addColumn("type")->setSelectFilter(Rule::getConstants('type'));
        $grid->addColumn("mode")->setSelectFilter(Rule::getConstants('mode'));
        $grid->addColumn("offer", "Offer Type")->setSelectFilter(Rule::getConstants('offer'))
            ->setCallback(function ($val, $dp) {
                $row = $dp->getSrc();
                return implode(", ", array_unique($row->actions->pluck('type')->toArray()));
            })->setFilteringFunc(function ($val, $dp) {
                $query = $dp->getBuilder();
                $query->whereHas('actions', function ($q) use ($val) {
                    $q->where('type', $val);
                });
            });
        $grid->addColumn("value", "Offer Value")->setCallback(function ($val, $dp) {
            $row = $dp->getSrc();
            return implode(", ", array_unique($row->actions->pluck('value')->toArray()));
        });
        $grid->addColumn("position")->setSortable();
        $grid->addColumn("stop", "Last Offer")->setBooleanFilter();
        $grid->addColumn("start_at")->setSortable()->isDate();
        $grid->addColumn("end_at")->setSortable()->isDate();
        $grid->addColumn("status")->setBooleanFilter('Active', 'Inactive');
        $grid->addColumn("edit", "Action")->setLink(route('web::rules.detail', ['id' => '%s']), ['id'], 'btn btn-sm', 'Edit');
        return $grid;
    }

    protected function getQuery()
    {
        return Rule::with('actions');
    }
}
