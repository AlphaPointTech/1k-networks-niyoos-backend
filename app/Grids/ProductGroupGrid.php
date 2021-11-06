<?php
namespace App\Grids;

use App\Grids\Core\Grid;
use App\Models\Group;

class ProductGroupGrid extends BaseGrid
{
    protected function setGrid(Grid $grid)
    {
        $grid->setName('product-group-grid');
        $grid->addColumn("id")->setSortable();
        $grid->addColumn("name")->setSearchFilter();
        $grid->addColumn("brand.name","Brand")->setSearchFilter();
        $grid->addColumn("products_count", "Product");
        $grid->addColumn("view", "Action")->setLink(route('web::product-groups.edit', ['id' => '%s']), ['id'], 'btn btn-sm  btn-secondary', 'view');
        return $grid;
    }

    protected function getQuery()
    {
        return Group::with('brand')->withCount('products');
    }
}
