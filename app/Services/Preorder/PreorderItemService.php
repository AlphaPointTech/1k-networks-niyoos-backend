<?php

namespace App\Services\Preorder;

use App\Models\Preorder;
use Ramsey\Uuid\Uuid;
use App\Models\Product;
use App\Models\PreorderItem;
use App\Services\Service;
use App\Services\Preorder\PreorderService;
use App\Exceptions\ServiceException;

class PreorderItemService extends Service
{
    public function fresh(Product $product, string $preorderId)
    {
        $item = new PreorderItem();
        $item->id = Uuid::uuid4();
        $item->quantity = 0;
        $item->preorder_id = $preorderId;
        $item->product()->associate($product);
        return $item;
    }

    public function upsert(Preorder $preorder, string $productId, float $quantity, bool $increase = false)
    {
        $itemFn = fn ($item) => $item->product_id == $productId;
        if ($quantity == 0 && $increase == false) {
            $items = $preorder->items->reject($itemFn);
            $preorder->setRelation('items', $items);
        } else {
            $item = $preorder->items->filter($itemFn)->first();
            if (empty($item)) {
                $product = Product::find($productId);
                $item = $this->fresh($product, $preorder->id);
                $preorder->items->push($item);
            }
            $item->quantity = $increase ? $item->quantity + $quantity : $quantity;
        }

        $preOrderService = new PreorderService();
        $preOrderService->build($preorder);
    }

    public function compute(PreorderItem $item)
    {
        $item->mrp = $item->product->mrp;
        $item->price = $item->product->price;
        $item->total = round($item->quantity * $item->price, 6);
        $taxPercentage = $item->product->taxGroup->taxes->reduce(fn ($sum, $tax) => $sum + $tax->percentage, 0);
        $taxPerUnit = $item->product->taxGroup->taxes->reduce(fn ($sum, $tax) => $sum + $tax->flat, 0);
        $totalWithoutTax = ($item->total - $taxPerUnit * $item->quantity) / (1 + ($taxPercentage / 100));
        $item->tax = round($item->total - $totalWithoutTax, 6);
        $item->subtotal = $item->total - $item->tax;
    }
}
