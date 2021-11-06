<?php
namespace App\Helpers\Inventory\Actions;

use App\Models\InventoryTransaction;
use App\Helpers\Inventory\Action;

class InitAction extends Action
{
    private $orderItem;

    public function __construct($inventory, $quantity)
    {
        parent::__construct($inventory, $quantity);
    }

    protected function getActionType()
    {
        return Action::TYPE_NEW;
    }

    protected function getTransactionType()
    {
        return InventoryTransaction::TYPE_INIT;
    }
}
