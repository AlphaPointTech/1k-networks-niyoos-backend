<?php
namespace App\Grids;

use App\Grids\Core\Grid;
use App\Models\Customer;

class CustomerGrid extends BaseGrid
{
    protected function setGrid(Grid $grid)
    {
        $grid->setName('order-grid');
        $grid->setDefaultSort(['created_at' => 'desc']);
        $grid->addColumn("id")->setSearchFilter();
        $grid->addColumn("type")->setSelectFilter(['b2b' => 'b2b', 'b2c' => 'b2c']);
        $grid->addColumn("first_name")->setSearchFilter();
        $grid->addColumn("last_name")->setSearchFilter();
        $grid->addColumn("mobile")->setSearchFilter();
        $grid->addColumn("orders_count", "Total Orders")->setSearchFilter();
        $grid->addColumn("pointsDetail", "Loyalty Points")->setSearchFilter()->setCallback(function ($val, $dp) {
            if(isset($val)){
                return $val->earned - ($val->redeemed + $val->expired);
            } else {
                return 0;
            }
        });
        $grid->addColumn("status")->setBooleanFilter("Active", "Inactive");
        $grid->addColumn('created_at')->setSortable()->setCallback(function ($val, $dp) {
            return $dp->getSrc()->created_at_local;
        });
        $grid->addColumn("view", "action")->setLink(route('web::customers.profile', ['id' => '%s']), ['id'], 'btn btn-sm  btn-secondary', 'view');
        return $grid;
    }

    protected function getQuery()
    {
        return Customer::withCount('orders');
    }
}
