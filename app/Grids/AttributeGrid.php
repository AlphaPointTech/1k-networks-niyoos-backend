<?php


namespace App\Grids;


use App\Grids\Core\Grid;
use App\Models\Attribute;

class AttributeGrid extends BaseGrid
{

    protected function setGrid(Grid $grid): Grid
    {
        $grid->setName('attribute-grid');
        $grid->addColumn('id')->setSortable();
        $grid->addColumn('name')->setSearchFilter();
        $grid->addColumn('type')->setSelectFilter($this->getTypes());
        $grid->addColumn('input_type')->setSelectFilter($this->getInputTypes());
        $grid->addColumn('default_value');
        $grid->addColumn('is_required')->setBooleanFilter('Yes', 'No')
            ->setCallback(function ($val, $dp) {
                return $val ? 'Yes' : 'No';
            });
        $grid->addColumn('position')->setSortable();
        $grid->addColumn('status')->setBooleanFilter('Active', 'Inactive')
            ->setCallback(function ($val, $dp) {
                $row = $dp->getSrc();
                return $row->status == 1 ? 'Yes' : 'No';
            });
        $grid->addColumn('edit', 'Action')->setCallback(function ($val, $dp) {
            $row = $dp->getSrc();
            $updateUrl = route('web::attributes.update');
            return "<button class='btn btn-sm update-attribute' data-values='$row' data-url='$updateUrl'>Edit</button>";
        });
        return $grid;
    }

    private function getTypes(): array
    {
        return Attribute::getConstants('TYPE');
    }

    public function getInputTypes(): array
    {
        return Attribute::getConstants('INPUT_TYPE');
    }

    protected function getQuery()
    {
        return Attribute::where('attribute_group_id', $this->data['id'])->newQuery();
    }
}
