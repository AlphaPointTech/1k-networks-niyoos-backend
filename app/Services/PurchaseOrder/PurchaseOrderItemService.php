<?php
namespace App\Services\PurchaseOrder;

use Illuminate\Http\Request;
use App\Models\PurchaseOrderItem;
use App\Exceptions\ServiceException;

trait PurchaseOrderItemService
{
    public function createItem($purchaseOrder, $data)
    {
        $purchaseOrderItem = $this->processItemData(new PurchaseOrderItem(), $data);
        $purchaseOrderItem = $this->updateStatus($purchaseOrderItem, PurchaseOrderItem::STATUS_PROCESSING);
        $purchaseOrderItem->purchaseOrder()->associate($purchaseOrder);
        $purchaseOrderItem->save();
    }

    private function processItemData($purchaseOrderItem, $data)
    {
        $purchaseOrderItem->product_id = $data['product_id'];
        $purchaseOrderItem->vendor_product_id = $data['vendor_product_id'];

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

    public function updateStatus($purchaseOrderItem, $status)
    {
        $purchaseOrderItem->status = $status;
        return $purchaseOrderItem;
    }
}
