<?php
namespace App\Helpers\Inventory\Actions;

use App\Helpers\Inventory\Action;
use App\Models\InventoryTransaction;
use App\Models\User;
use App\Models\Inventory;

class WriteOff extends Action
{
    private $user;
    private $additionalInfo;

    public function __construct(Inventory $inventory, $quantity, $remarks, User $user, $additionalInfo)
    {
        //validate additional info
        $this->additionalInfo = json_encode($additionalInfo);
        $this->user = $user;
        parent::__construct($inventory, $quantity, $remarks);
    }

    protected function getActionType()
    {
        return Action::TYPE_DECREMENT;
    }

    protected function getTransactionType()
    {
        return InventoryTransaction::TYPE_WRITE_OFF;
    }

    protected function getAdditionalInfo()
    {
        return $this->additionalInfo;
    }

    protected function getUser()
    {
        return $this->user;
    }
}
