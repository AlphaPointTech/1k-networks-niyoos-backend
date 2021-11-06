<?php


namespace App\Grids;

use App\Grids\Core\Grid;
use App\Models\Role;

class RoleGrid extends BaseGrid
{
    protected function setGrid(Grid $grid)
    {
        $grid->setName("role-grid");
        $grid->addColumn("id");
        $grid->addColumn("name", "Role")->setSearchFilter();
        $grid->addColumn("employees_count", "No. of Users");
        $grid->addColumn("edit", "Action")->setLink(route('web::roles.edit', ['id' => '%s']), ['id'], 'btn btn-sm', 'Edit');
        return $grid;
    }

    protected function getQuery()
    {
        return Role::withCount('users');
    }
}
