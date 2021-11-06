<?php
namespace App\Grids;

use App\Grids\Core\Grid;
use App\Models\Order;
use App\Models\OrderItem;

class CustomerOrderGrid extends BaseGrid
{

    protected function setGrid(Grid $grid)
    {
        $grid->setName('order-grid');
        $grid->setDefaultSort(['created_at' => 'desc']);
        $grid->addColumn("ref_id", "Order No.")->setSearchFilter();
        $grid->addColumn("invoice_number", "Invoice")->setSearchFilter();
        $grid->addColumn("store.name","store")->setSearchFilter();
        $grid->addColumn("items_count","items");
        $grid->addColumn("qty")->setCallback(function ($val, $dp) {
            $row = $dp->getSrc();
            return $row->items->where('status', OrderItem::STATUS_FULFILLED)->sum('quantity');
        });
        $grid->addColumn("subtotal");
        $grid->addColumn("tax");
        $grid->addColumn("discount");
        $grid->addColumn("total")->setSortable();
        $grid->addColumn("status")->setSelectFilter($this->getOrderStatusOptions());
        $grid->addColumn('created_at',"created at")->setSortable()->setCallback(function ($val, $dp) {
            return $dp->getSrc()->created_at_local;
        });
        $grid->addColumn("view", "Action")->setLink(route('web::orders.view', ['id' => '%s']), ['id'], 'btn btn-sm  btn-secondary', 'view');
        return $grid;
    }

    private function getOrderStatusOptions()
    {
        return Order::getConstants("STATUS");
    }

    protected function getQuery()
    {
        return Order::where('customer_id', $this->data["customer_id"])->with('items','customer', 'store');
    }
}
