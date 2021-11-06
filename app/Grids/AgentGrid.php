<?php


namespace App\Grids;

use App\Grids\Core\Grid;
use App\Models\Agent;

class AgentGrid extends BaseGrid
{
    protected function setGrid(Grid $grid)
    {
        $grid->setName('agent-grid');
        $grid->addColumn("id");
        $grid->addColumn("name")->setSearchFilter();
        $grid->addColumn("email")->setSearchFilter();
        $grid->addColumn("mobile")->setSearchFilter();
        $grid->addColumn("type")->setSearchFilter();
        $grid->addColumn("status")->setBooleanFilter('Active', 'Inactive');
        $grid->addColumn("view", "Action")->setLink(route('web::agents.edit', ['id' => '%s']), ['id'], 'btn btn-sm  btn-secondary', 'view');
        return $grid;
    }

    protected function getQuery()
    {
        return (new Agent())->newQuery();
    }
}
