<?php
namespace App\Grids;

use App\Grids\Core\Grid;
use App\Models\Tag;

class TagGrid extends BaseGrid
{
    protected function setGrid(Grid $grid)
    {
        $grid->setName('tag-grid');
        $grid->addColumn("id")->setSearchFilter()->setSortable();
        $grid->addColumn("name")->setSearchFilter();
        $grid->addColumn("status")->setBooleanFilter("Active", "Inactive");
        // $grid->addColumn("products_count", "Assigned Products");
        $grid->addColumn('type')->setSelectFilter($this->getTypes())
        ->setCallback(function($val,$dp){
            return strtoupper(str_replace('_', ' ', $val));
        });
        $grid->addColumn("created_at")->isDate();
        $grid->addColumn("view", "Edit")->setLink(route('web::tags.edit', ['id' => '%s']), ['id'], 'btn btn-sm btn-secondary', 'Edit');
        // $grid->addColumn("view", "Delete")->setLink(route('web::tags.delete', ['id' => '%s']), ['id'], 'btn btn-sm btn-danger', 'Delete');
        return $grid;
    }

    protected function getQuery()
    {
        return Tag::withCount('products')->orderBy('created_at', 'DESC');
    }

    private function getTypes()
    {
        return Tag::getConstants('TYPE');
    }
}
