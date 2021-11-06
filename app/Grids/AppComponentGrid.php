<?php
namespace App\Grids;

use App\Grids\Core\Grid;
use App\Models\AppComponent\AppComponent;

class AppComponentGrid extends BaseGrid
{
    protected function setGrid(Grid $grid)
    {
        $grid->setName('app-component-grid');
        $grid->addColumn("id")->setSortable();
        $grid->addColumn("name")->setSearchFilter();
        $grid->addColumn("type")->setSearchFilter();
        $grid->addColumn("page")->setSearchFilter();
        $grid->addColumn("rows")->setSearchFilter();
        $grid->addColumn("columns")->setSearchFilter();
        $grid->addColumn("order")->setSearchFilter();
        $grid->addColumn("active")->setBooleanFilter("Active", "Inactive");
        return $grid;
    }

    protected function getQuery()
    {
        return AppComponent::query();
    }
}
