<?php
namespace App\Grids;

use App\Grids\Core\Grid;
use App\Models\Offer;

class OfferGrid extends BaseGrid
{
    protected function setGrid(Grid $grid)
    {
        $grid->setName('offer-grid');
        $grid->addColumn("id");
        // $grid->addColumn("code", "Coupon Code")->setSearchFilter();
        // $grid->addColumn("title", "Title")->setSearchFilter();
        // $grid->addColumn("valid_to", "Valid To")->setSearchFilter();
        // $grid->addColumn("valid_from","Valid From")->setSearchFilter();
        // $grid->addColumn("active")->setBooleanFilter('Active', 'Inactive');
        $grid->addColumn("view", "Action")->setLink(route('web::coupons.edit', ['id' => '%s']), ['id'], 'btn btn-sm  btn-secondary', 'view');
        return $grid;
    }

    protected function getQuery()
    {
        return (new Offer())->newQuery();
    }
}
