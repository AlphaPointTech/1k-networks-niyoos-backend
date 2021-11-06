<?php


namespace App\Grids;


use App\Grids\Core\Grid;
use App\Models\AttributeGroup;
use Illuminate\Database\Eloquent\Builder;

class AttributeGroupGrid extends BaseGrid
{

    protected function setGrid(Grid $grid): Grid
    {
        $grid->setName('attribute-group-grid');
        $grid->addColumn('id')->setSortable();
        $grid->addColumn('name')->setSearchFilter();
        $grid->addColumn('description');
        $grid->addColumn('position')->setSortable();
        $grid->addColumn('edit', 'Action')->setCallback(function ($val, $dp) {
            $row = $dp->getSrc();
            $updateUrl = route('web::attribute-groups.update');
            return "<button class='btn btn-sm update-attribute-group' data-values='$row' data-url='$updateUrl'>Edit</button>";
        });
        $grid->addColumn('attributes', "View Attributes")->setLink(route('web::attributes.index', ['id' => '%s']), ['id'], 'btn btn-sm  btn-secondary', 'View');
        return $grid;
    }

    protected function getQuery(): Builder
    {
        return (new AttributeGroup())->newQuery();
    }
}
