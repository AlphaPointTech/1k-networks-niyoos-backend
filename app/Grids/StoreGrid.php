<?php

namespace App\Grids;

use App\Grids\Core\Grid;
use App\Models\Store;

class StoreGrid extends BaseGrid
{
    protected function setGrid(Grid $grid)
    {
        $grid->setName('store-grid');
        $grid->addColumn("id")->setSortable();
        $grid->addColumn("name")->setSearchFilter();
        $grid->addColumn("city")->setSearchFilter();
        $grid->addColumn("state")->setSearchFilter();
        $grid->addColumn("pincode")->setSearchFilter();
        $grid->addColumn("gstin")->setSearchFilter();
        $grid->addColumn("mobile")->setSearchFilter();

        $grid->addColumn("app_enabled", "App Enabled")->setBooleanFilter("Yes", "No")
            ->setCallback(function ($val, $dp) {
                $store = $dp->getSrc();
                return $store->isAppEnabled() ? "Yes" : "No";
            })
            ->setFilteringFunc(function ($val, $dp) {
                $query = $dp->getBuilder();
                $query->whereHas('storeParam', function ($q) use ($val) {
                    $q->where('app_enabled', $val);
                });
            });

        $grid->addColumn("delivery_enabled")->setBooleanFilter("Yes", "No")
            ->setCallback(function ($val, $dp) {
                $store = $dp->getSrc();
                return $store->isDeliveryEnabled() ? "Yes" : "No";
            })
            ->setFilteringFunc(function ($val, $dp) {
                $query = $dp->getBuilder();
                $query->whereHas('storeParam', function ($q) use ($val) {
                    $q->where('delivery_enabled', $val);
                });
            });
        $grid->addColumn("storeParam.max_delivery_distance", "Max Delivery Distance")->setSortable();
        $grid->addColumn("status")->setBooleanFilter("Active", "Inactive");
        $grid->addColumn("view", "Action")->setLink(route('web::stores.edit', ['id' => '%s']), ['id'], 'btn btn-sm  btn-secondary', 'view');
        return $grid;
    }

    protected function getQuery()
    {
        return Store::with('chain', 'storeParam');
    }
}
