<?php
namespace App\Services\PurchaseOrder;

use Illuminate\Http\Request;
use App\Services\Service;
use App\Exceptions\ServiceException;
use App\Models\PurchaseOrder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PurchaseOrderService extends Service
{
    use PurchaseOrderItemService, GroupPurchaseOrderItemService;

    private $items;

    private function init($payload)
    {
        $this->items = $payload['products'];
    }

    private function createItems($purchaseOrder)
    {
        foreach($this->items as $item)
        {
            $this->createItem($purchaseOrder, $item);
        }
    }

    private function createGroupItems($purchaseOrder)
    {
        foreach($this->items as $item)
        {
            $this->createGroupItem($purchaseOrder, $item);
        }
    }

    private function processPurchaseOrderData($purchaseOrder, $data)
    {
        $purchaseOrder->vendor_id = 1;
        $purchaseOrder->store_id = $data['store_id'];

        return $purchaseOrder;
    }

    public function create($payload, $po)
    {
        $this->init($payload);

        $purchaseOrder = DB::transaction(function() use($payload, $po){

            // if (!empty($po) && $po->store_id == $payload['store_id']) {
            //   $purchaseOrder = $po;
            // } else
            {
              $purchaseOrder = new PurchaseOrder();
              $purchaseOrder = $this->processPurchaseOrderData($purchaseOrder, $payload);
              $purchaseOrder = $this->updateStatus($purchaseOrder, PurchaseOrder::STATUS_GENERATED);

              $purchaseOrder->save();
            }
            // $this->createItems($purchaseOrder);
            $this->createGroupItems($purchaseOrder);

            return $purchaseOrder;
        });

        return $purchaseOrder;
    }

    public function updateStatus($purchaseOrder, $status)
    {
        $purchaseOrder->status = $status;
        return $purchaseOrder;
    }

    public function updateNTOrderInfo($purchaseOrder, $data)
    {
        if (isset($data['order_id'])) {
            $purchaseOrder->vendor_order_id = $data['order_id'];
            $purchaseOrder = $this->updateStatus($purchaseOrder, PurchaseOrder::STATUS_PROCESSING);
        } else {
            $purchaseOrder = $this->updateStatus($purchaseOrder, PurchaseOrder::STATUS_CANCELLED);
        }
        $purchaseOrder->save();
        $purchaseOrder->load('items');
    }

    public function updateNTCartInfo($purchaseOrder, $data)
    {
        if (!empty($data)) {
            $purchaseOrder = $this->updateStatus($purchaseOrder, PurchaseOrder::STATUS_CANCELLED);
            $purchaseOrder->save();
        }
        $purchaseOrder->load('groupItems');
        if (empty($data['items'])) {
            return;
        }

        foreach($data['items'] as $item) {
            $groupPurchaseItem = $purchaseOrder->groupItems->where('group_id', $item['group_id'])->first();
            $groupPurchaseItem->ordered_quantity = $item['ordered_quantity'];
            $groupPurchaseItem->in_process_quantity = $item['in_process_quantity'];
            $groupPurchaseItem->save();
        }
    }
}
