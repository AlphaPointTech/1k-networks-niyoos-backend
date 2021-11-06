<?php

namespace App\Services\Preorder;

use App\Exceptions\ServiceException;
use Ramsey\Uuid\Uuid;
use App\Models\Preorder;
use App\Models\PreorderItem;
use App\Services\Service;
use App\Services\Preorder\PreorderItemService;
use App\Models\Order;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class PreorderService extends Service
{
    public function fresh(string $storeId, string $customerId)
    {
        $preorder = new Preorder();
        $preorder->id = Uuid::uuid4();
        $preorder->store_id = $storeId;
        $preorder->customer_id = $customerId;
        $preorder->setRelation('items', new Collection([]));
        return $preorder;
    }

    public function build(Preorder $preorder)
    {
        $items = $preorder->items;
        // $items->transform(fn ($item) => $item->setRelation('discounts', collect([])));
        $preorder->setRelation('items', $items);
        //TODO: Eager load everything needed to build the list moving forward
        $preorder->loadMissing('items');
        $preorder->items->load(['product' => function ($query) use ($preorder) {
            $query->withProductStore($preorder->store_id)->with('taxGroup.taxes');
        }]);

        $this->compute($preorder);
        $this->persist($preorder);
        $this->validate($preorder);
    }

    private function compute(Preorder $preorder)
    {
        $preorder->subtotal = $preorder->tax =  $preorder->total = $preorder->rounded = 0;
        foreach ($preorder->items as $item) {
            (new PreorderItemService())->compute($item);
            $preorder->subtotal += $item->subtotal;
            $preorder->tax += $item->tax;
            $preorder->total += $item->total;
        }
        $preorder->subtotal = round($preorder->subtotal, 6);
        $preorder->tax = round($preorder->tax, 6);
        $preorder->total = round($preorder->total, 6);
        $preorder->rounded = round($preorder->total, 0) - $preorder->total;
        $preorder->total = $preorder->total + $preorder->rounded;
    }

    private function persist(Preorder $preorder)
    {
        $itemIds = $preorder->items->pluck('id')->toArray();
        DB::transaction(function () use ($preorder, $itemIds) {
            PreorderItem::where('preorder_id', $preorder->id)->whereNotIn('id', $itemIds)->delete();
            $preorder->save();
            if ($preorder->items->isNotEmpty()) {
                $fields = ['mrp', 'price', 'quantity', 'subtotal', 'tax', 'total'];
                PreorderItem::upsert($preorder->items->map->getAttributes()->toArray(), [], $fields);
            }
        });
        $preorder->unsetRelations();
        $preorder->refresh();
        $preorder->load('items.product.brand', 'items.product.category');
    }

    private function validate(Preorder $preorder)
    {
        $preorder->valid = true;
        $preorder->loadMissing('items.product');
        $products = new Collection($preorder->items->pluck('product'));

        foreach ($preorder->items as $item) {
            //any preorder item check goes here
        }
    }

    public function destroy(Preorder $preorder, Order $order)
    {
        Preorder::where('id', $preorder->id)->update(['order_id' => $order->id]);
    }
}
