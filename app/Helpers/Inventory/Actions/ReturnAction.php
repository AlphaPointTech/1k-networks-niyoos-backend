<?php
namespace App\Helpers\Inventory\Actions;

use App\Models\InventoryTransaction;
use App\Helpers\Inventory\Action;

class ReturnAction extends Action
{
    private $orderItem;

    public function __construct($inventory,$quantity,$orderItem)
    {
        $this->orderItem = $orderItem;
        parent::__construct($inventory, $quantity);
    }

    protected function getSource()
    {
        return $this->orderItem;
    }

    protected function getActionType()
    {
        return Action::TYPE_INCREMENT;
    }

    protected function getTransactionType()
    {
        return InventoryTransaction::TYPE_RETURN;
    }
}
