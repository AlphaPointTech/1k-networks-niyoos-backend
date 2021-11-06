<?php


namespace App\Grids;

use App\Grids\Core\Grid;
use App\Models\AppComponent\AppObject;

class AppObjectGrid extends BaseGrid
{
    protected function setGrid(Grid $grid)
    {
        $grid->setName('object-grid');
        $grid->addColumn("id");
        $grid->addColumn("name")->setSearchFilter();
        $grid->addColumn("active")->setBooleanFilter('Active', 'Inactive');
        $grid->addColumn("view", "Action")->setLink(route('web::objects.edit', ['id' => '%s']), ['id'], 'btn btn-sm  btn-secondary', 'view');
        return $grid;
    }

    protected function getQuery()
    {
        return (new AppObject())->newQuery();
    }
}
