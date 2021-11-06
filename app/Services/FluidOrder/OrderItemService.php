<?php

namespace App\Services\FluidOrder;

use App\Exceptions\ServiceException;
use App\Helpers\Inventory\Actions\ReturnAction;
use App\Helpers\Inventory\Actions\SaleAction;
use App\Models\Inventory;
use App\Models\OrderItem;
use App\Services\Service;

//Temp Class: Will be removed/updated once inventory module is built
class OrderItemService extends Service
{
    public function modifyInventory(OrderItem $orderItem, int $storeId): void
    {
        switch ($orderItem->status) {
            case OrderItem::STATUS_FULFILLED:
                $this->deductInventory($orderItem, $orderItem->order->store_id);
                break;

            case OrderItem::STATUS_RETURNED:
                $this->increaseInventory($orderItem, $orderItem->order->store_id);
                break;

            default:
                break;
        }
    }

    private function deductInventory(OrderItem $orderItem, int $storeId): void
    {
        $inventories = Inventory::getAvailableInventoryLots($orderItem->product_id, $storeId);
        $totalInventory = $inventories->isNotEmpty() ? $inventories->sum('quantity') : 0;

        //if product is out of stock
        if ($totalInventory == 0) {
            $lastInventoryLot = Inventory::getLatestInventoryLot($orderItem->product_id, $storeId);
            if (empty($lastInventoryLot)) {
                throw new ServiceException('No Inventory lot present! for ' . $orderItem->product_id);
            }
            (new SaleAction($lastInventoryLot, $orderItem->quantity, $orderItem))->commit();
            return;
        }
        $toDeduct = $orderItem->quantity;
        $iterationCount = 0;
        $inventoryRowsCount = $inventories->count();

        foreach ($inventories as $inventory) {
            $iterationCount++;
            // deduct all inventory from the last lot if no more inventory is available, stock goes negative
            if ($inventory->quantity >= $toDeduct || $iterationCount == $inventoryRowsCount) {
                $deductQuantity = $toDeduct;
                $toDeduct = 0;
            } else {
                $deductQuantity = $inventory->quantity;
                $toDeduct -= $inventory->quantity;
            }

            (new SaleAction($inventory, $deductQuantity, $orderItem))->commit();
            if ($toDeduct == 0)  break;
        }
    }

    private function increaseInventory(OrderItem $orderItem, int $storeId): void
    {
        //TODO:: handle cases with unidentified returns (returns with no orderitem history)
        $toIncrease = abs($orderItem->quantity);
        $inventories = Inventory::getLotsByOrderItem($orderItem->parent_id);
        foreach ($inventories as $inventory) {
            $qtyInTransaction = abs($inventory->transactions->first()->quantity);
            if ($qtyInTransaction >= $toIncrease) {
                $quantity = $toIncrease;
                $toIncrease = 0;
            } else {
                $quantity = $qtyInTransaction;
                $toIncrease -= $qtyInTransaction;
            }

            (new ReturnAction($inventory, $quantity, $orderItem))->commit();
            if ($toIncrease == 0)  break;
        }
    }
}
