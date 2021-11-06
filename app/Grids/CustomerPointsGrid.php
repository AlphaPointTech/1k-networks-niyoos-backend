<?php
namespace App\Grids;

use App\Grids\Core\Grid;
use App\Models\LoyaltyPoint;

class CustomerPointsGrid extends BaseGrid
{

    protected function setGrid(Grid $grid)
    {
        $grid->setName('points-grid');
        $grid->setDefaultSort(['created_at' => 'desc']);
        $grid->addColumn("id");
        $grid->addColumn("order_id");
        $grid->addColumn("points");
        $grid->addColumn("type");
        $grid->addColumn("description");
        $grid->addColumn("status");
        $grid->addColumn('created_at',"created at")->setSortable()->setCallback(function ($val, $dp) {
            return $dp->getSrc()->created_at_local;
        });
        return $grid;
    }

    protected function getQuery()
    {
        return LoyaltyPoint::where('customer_id', $this->data["customer_id"]);
    }
}
