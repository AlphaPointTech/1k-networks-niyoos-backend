<?php
namespace App\Grids;

use App\Grids\Core\Grid;
use App\Models\Store;

class VirtualPaymentStoreGrid extends BaseGrid
{
    protected function setGrid(Grid $grid)
    {
    		$grid->setName("vrtual_accounts");

        $grid->addColumn("id", "Store ID");
        $grid->addColumn("name")->setSearchFilter();
        $grid->addColumn("address");
        $grid->addColumn("storeParam.payment_qr_code", "QR Code")->setLink(route('web::stores.paymentQRCode', ['id' => '%s']), ['id'], 'link');
        $grid->addColumn("storeParam.virtual_account", "Virtual Account")->setSearchFilter();
        $grid->addColumn("view", "Action")->setLink(route('web::vpa.stores.payments', ['id' => '%s']), ['id'], 'btn btn-sm  btn-secondary', 'View Payments');

        return $grid;
    }

    protected function getQuery()
    {
        return Store::whereHas('storeParam', function($q) {
                    $q->whereNotnull('virtual_account');
                })->with('storeParam');
    }
}
