<?php
namespace App\Services\PurchaseOrder;

use Illuminate\Http\Request;
use App\Models\GroupPurchaseOrderItem;
use App\Exceptions\ServiceException;

trait GroupPurchaseOrderItemService
{
    public function createGroupItem($purchaseOrder, $data)
    {
        $purchaseOrderItem = $this->processGroupItemData(new GroupPurchaseOrderItem(), $data);
        $purchaseOrderItem = $this->updateGroupItemStatus($purchaseOrderItem, GroupPurchaseOrderItem::STATUS_PROCESSING);
        $purchaseOrderItem->purchaseOrder()->associate($purchaseOrder);
        $purchaseOrderItem->save();
    }

    private function processGroupItemData($purchaseOrderItem, $data)
    {
        if (!empty($data['product_id'])) {
          $purchaseOrderItem->product_id = $data['product_id'];
        }
        $purchaseOrderItem->group_id = $data['group_id'];
        $purchaseOrderItem->stock = $data['stock'];

        if (isset($data['requested_quantity'])) {
          $purchaseOrderItem->requested_quantity = $data['requested_quantity'];
        }
        if (isset($data['ordered_quantity'])) {
          $purchaseOrderItem->requested_quantity = $data['ordered_quantity'];
        }
        if (isset($data['in_process_quantity'])) {
          $purchaseOrderItem->requested_quantity = $data['in_process_quantity'];
        }

        return $purchaseOrderItem;
    }

    public function updateGroupItemStatus($purchaseOrderItem, $status)
    {
        $purchaseOrderItem->status = $status;
        return $purchaseOrderItem;
    }
}
