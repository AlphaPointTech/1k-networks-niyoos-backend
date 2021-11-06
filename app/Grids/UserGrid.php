<?php


namespace App\Grids;

use App\Grids\Core\Grid;
use App\Models\User;

class UserGrid extends BaseGrid
{
    protected function setGrid(Grid $grid)
    {
        $grid->setName('user-grid');
        $grid->addColumn("id");
        $grid->addColumn("name")->setSearchFilter();
        $grid->addColumn("email")->setSearchFilter();
        $grid->addColumn("status")->setBooleanFilter('Active', 'Inactive');
        $grid->addColumn("view", "Action")->setLink(route('web::users.edit', ['id' => '%s']), ['id'], 'btn btn-sm  btn-secondary', 'view');
        return $grid;
    }

    protected function getQuery()
    {
        return (new User())->newQuery();
    }
}
