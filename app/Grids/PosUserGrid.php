<?php


namespace App\Grids;

use App\Grids\Core\Grid;
use App\Models\PosUser;

class PosUserGrid extends BaseGrid
{
    protected function setGrid(Grid $grid)
    {
        $grid->setName('pos-user-grid');
        $grid->addColumn("id");
        $grid->addColumn("name")->setSearchFilter();
        $grid->addColumn("store.name","store")->setSearchFilter();
        $grid->addColumn("mobile")->setSearchFilter();
        $grid->addColumn("status")->setBooleanFilter('Active', 'Inactive');
        $grid->addColumn("verified")->setBooleanFilter('Yes', 'No');
        $grid->addColumn("view", "Action")->setLink(route('web::pos-users.edit', ['id' => '%s']), ['id'], 'btn btn-sm  btn-secondary', 'view');
        return $grid;
    }

    protected function getQuery()
    {
        return PosUser::with('store');
    }
}
