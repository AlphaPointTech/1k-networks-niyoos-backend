<?php
namespace App\Grids;

use App\Grids\Core\Grid;
use App\Models\Order;
use App\Models\OrderItem;

class OrderGrid extends BaseGrid
{
    protected function setGrid(Grid $grid)
    {
        $grid->setName('order-grid');
        $grid->setDefaultSort(['created_at' => 'desc']);
        $grid->addColumn("ref_id", "Order No.")->setSearchFilter();
        $grid->addColumn("invoice_number", "Invoice")->setSearchFilter();
        $grid->addColumn("store.name","store")->setSearchFilter();
        $grid->addColumn("customer.mobile","Customer")->setSearchFilter();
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
        $grid->addColumn("platform", "Platform")->setSelectFilter($this->getOrderPlatformOptions());
        $grid->addColumn("mode", "Shipping Mode")->setCallback(function ($val, $dp) {
            $order = $dp->getSrc();
            return $order->shipping_mode;
        });
        $grid->addColumn('ordered_at')->setSortable()->setCallback(function ($val, $dp) {
            $order = $dp->getSrc();
            return $order->getLocalDate($order->ordered_at);
        });
        $grid->addColumn('invoiced_at')->setSortable()->setCallback(function ($val, $dp) {
            $order = $dp->getSrc();
            if(!empty($order->invoiced_at)) {
                return $order->getLocalDate($order->invoiced_at);
            }
            return ;
        });
        $grid->addColumn("view", "Action")->setLink(route('web::orders.view', ['id' => '%s']), ['id'], 'btn btn-sm  btn-secondary', 'view');
        return $grid;
    }

    private function getOrderStatusOptions()
    {
        return Order::getConstants("STATUS");
    }

    private function getOrderPlatformOptions()
    {
        return Order::getConstants("PLATFORM");
    }

    protected function getQuery()
    {
        return Order::withCount('items')->with('items','customer','store');
    }
}
