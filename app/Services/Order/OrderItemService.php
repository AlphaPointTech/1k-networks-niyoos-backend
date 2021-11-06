<?php
namespace App\Services\Order;

use App\Models\OrderItemRule;
use App\Models\Rule;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Inventory;
use App\Models\OrderItemTax;
use App\Models\OrderItemDiscount;
use App\Helpers\Inventory\Actions\SaleAction;
use App\Helpers\Inventory\Actions\ReturnAction;
use App\Exceptions\ServiceException;
use Ramsey\Uuid\Uuid;

trait OrderItemService
{
    public function createItem(Order $order, array $data): void
    {
        $orderItem = $this->processItemData(new OrderItem(), $data);
        $orderItem->created_at = $order->created_at;

        //hack for old  pos versions, remove once all pos versions are updated
        $parentItemId = $data['parent_item']['id'] ?? null;
        if(is_numeric($parentItemId)) {
            $parentItem = OrderItem::where('old_id', $parentItemId)->first();
            $parentItemId = $parentItem->id;
        }
        $orderItem->parent_item = $parentItemId;
        $orderItem->order()->associate($order);
        $orderItem->save();

        if(array_has($data, 'taxes')) {
            $this->createItemTaxes($orderItem, $data['taxes']);
        }

        if(array_has($data, 'discounts')) {
            $this->createItemDiscounts($orderItem, $data['discounts']);
        }

        // if(array_has($data, 'rule')) {
        //     $this->createItemDiscountRules($orderItem, $data['rule']);
        // }

        $this->modifyInventory($orderItem, $order->store_id);
    }

    public function updateItem(Order $order, OrderItem $orderItem, array $data): void
    {
        $orderItem = $this->processItemData($orderItem, $data);
        $orderItem->save();

        //Check are taxes/discounts changed, update taxes & discounts
        if($data['tax'] != $orderItem->tax || $data['quantity'] != $orderItem->quantity) {
            $orderItem->taxes()->delete();
            $this->createItemTaxes($orderItem, $data['taxes']);
        }

        if($data['discount'] != $orderItem->discount) {
            $orderItem->discounts()->delete();
            $this->createItemDiscounts($orderItem, $data['discounts']);
        }

        // if($data['rule'] != $orderItem->rule) {
        //     $this->createItemDiscountRules($orderItem, $data['rule']);
        // }

        $this->modifyInventory($orderItem, $order->store_id);
    }

    public function createItemTaxes(OrderItem $orderItem, array $taxes): void
    {
        foreach($taxes as $tax)
        {
            $orderItemTax = new OrderItemTax();
            $orderItemTax->name = $tax['name'];
            $orderItemTax->percentage = $tax['percentage'];
            $orderItemTax->value = $tax['value'];
            $orderItemTax->created_at = $orderItem->created_at;
            $orderItemTax->orderItem()->associate($orderItem);
            $orderItemTax->save();
        }
    }

    public function createItemDiscounts(OrderItem $orderItem, array $discounts): void
    {
        foreach($discounts as $discount)
        {
            $itemDiscount = new OrderItemDiscount();
            //hack to support older version of pos
            $itemDiscount->type = $discount['type'] ?? null;
            $itemDiscount->value = $discount['discount'] ?? $discount['value'];
            $itemDiscount->rule_id = !empty($discount['rule'])? $discount['rule']['id'] : null;
            $itemDiscount->created_at = $orderItem->created_at;
            $itemDiscount->orderItem()->associate($orderItem);
            $itemDiscount->save();
        }

    }

    // public function createItemDiscountRules(OrderItem $orderItem, $rule): void
    // {
    //     if(!empty($rule))
    //     {
    //         $orderItemRule = new OrderItemRule();
    //         $orderItemRule->rule_id = $rule['rule_id'];
    //         $orderItemRule->discount = $rule['discount'];
    //         $orderItemRule->orderItem()->associate($orderItem);
    //         $orderItemRule->save();
    //     }
    // }

    private function processItemData(OrderItem $orderItem, array $data): OrderItem
    {
        $orderItem->id = $data['id'] ?? null;
        $orderItem->product_id = $data['product']['id'];
        $orderItem->quantity = $data['quantity'];
        $orderItem->uom = $data['product']['uom'];
        //hack to fix mrp issue, to be removed later
        $orderItem->mrp = $data['mrp'] ?? $data['product']['mrp'];
        $orderItem->price = $data['price'];
        $orderItem->original_price = $data['product']['price'];
        $orderItem->subtotal = $data['subtotal'];
        $orderItem->tax = $data['tax'];
        $orderItem->discount = (!empty($data['source']) && ($data['source'] == 'customer')) ? $data['discount'] : array_sum(array_pluck($data['discounts'], 'discount'));
        $orderItem->total = $data['total'];
        $orderItem->status = $data['status'];
        $orderItem->total = $data['total'];
        //added default source to support older versions, remove later
        $orderItem->source = $data['source'] ??  OrderItem::PLATFORM_POS;

        return $orderItem;
    }

    private function modifyInventory(OrderItem $orderItem, int $storeId): void
    {
        switch($orderItem->status) {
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
        if($totalInventory == 0) {
            $lastInventoryLot = Inventory::getLatestInventoryLot($orderItem->product_id, $storeId);
            if (empty($lastInventoryLot)) {
                throw new ServiceException('No Inventory lot present! for '.$orderItem->product_id);
            }
            (new SaleAction($lastInventoryLot, $orderItem->quantity, $orderItem))->commit();
            return;
        }
        $toDeduct = $orderItem->quantity;
        $iterationCount = 0;
        $inventoryRowsCount = $inventories->count();

        foreach($inventories as $inventory) {
            $iterationCount++;
            // deduct all inventory from the last lot if no more inventory is available, stock goes negative
            if($inventory->quantity >= $toDeduct || $iterationCount == $inventoryRowsCount) {
                $deductQuantity = $toDeduct;
                $toDeduct = 0;
            }
            else {
                $deductQuantity = $inventory->quantity;
                $toDeduct -= $inventory->quantity;
            }

            (new SaleAction($inventory, $deductQuantity, $orderItem))->commit();
            if($toDeduct == 0)  break;
        }
    }

    private function increaseInventory(OrderItem $orderItem, int $storeId): void
    {
        //TODO:: handle cases with unidentified returns (returns with no orderitem history)
        $toIncrease = abs($orderItem->quantity);
        $inventories = Inventory::getLotsByOrderItem($orderItem->parent_item);
        foreach($inventories as $inventory) {
            $qtyInTransaction = abs($inventory->transactions->first()->quantity);
            if($qtyInTransaction >= $toIncrease){
                $quantity = $toIncrease;
                $toIncrease = 0;
            }
            else {
                $quantity = $qtyInTransaction;
                $toIncrease -= $qtyInTransaction;
            }

            (new ReturnAction($inventory, $quantity, $orderItem))->commit();
            if($toIncrease == 0)  break;
        }
    }
}
