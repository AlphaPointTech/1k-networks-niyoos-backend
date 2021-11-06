<?php

namespace App\Services\RapidCart;

use App\Models\Cart;
use Ramsey\Uuid\Uuid;
use App\Models\Product;
use App\Models\CartItem;
use App\Services\Service;
use App\Exceptions\ServiceException;

class CartItemService extends Service
{
    public function fresh(Product $product, string $cartId)
    {
        $item = new CartItem();
        $item->id = Uuid::uuid4();
        $item->quantity = 0;
        $item->cart_id = $cartId;
        $item->product()->associate($product);
        $item->source = CartItem::SOURCE_MANUAL;
        $item->parent_id = null;
        $item->setRelation('discounts', collect([]));
        return $item;
    }

    public function upsert(Cart $cart, MetaDto $metaDto, string $productId, float $quantity, bool $increase = false)
    {
        $error = $itemId = null;
        $itemFn = fn ($item) => $item->product_id == $productId && $item->source == CartItem::SOURCE_MANUAL;
        if ($quantity == 0 && $increase == false) {
            $items = $cart->items->reject($itemFn);
            $cart->setRelation('items', $items);
        } else {
            $item = $cart->items->filter($itemFn)->first();
            if (empty($item)) {
                //TODO: Add check for active product
                $product = Product::find($productId);
                $item = $this->fresh($product, $cart->id);
                $cart->items->push($item);
            }
            $item->quantity = $increase ? $item->quantity + $quantity : $quantity;
            $stock = floatval($item->product->inventories()->active()
                ->where('store_id', $cart->store_id)->sum('quantity'));

            $maxAllowedQty = $item->product->getMaxAllowedQty();
            $allowed = min($stock, $maxAllowedQty);
            if ($stock <= 0) {
                throw new ServiceException("Product is out of stock");
            } else if ($item->quantity > $allowed) {
                $itemId = $item->id;
                $error = "You cannot add more than $allowed of this product";
                $item->quantity = $allowed;
            }
        }
        $cartService = new CartService();
        $cartService->build($cart, $metaDto);
        if (!empty($error)) {
            $item = $cart->items->where('id', $itemId)->first();
            $item->error = $error;
        }
    }

    public function compute(CartItem $item)
    {
        $item->mrp = $item->product->mrp;
        $item->price = $item->source == CartItem::SOURCE_MANUAL ? $item->product->dynamic_price : $item->price;
        $item->discount = $item->discounts->reduce(fn ($sum, $discount) => $sum + $discount->value, 0);
        $item->total = round($item->quantity * $item->price - $item->discount, 6);
        $taxPercentage = $item->product->taxGroup->taxes->reduce(fn ($sum, $tax) => $sum + $tax->percentage, 0);
        $taxPerUnit = $item->product->taxGroup->taxes->reduce(fn ($sum, $tax) => $sum + $tax->flat, 0);
        $totalWithoutTax = ($item->total - $taxPerUnit * $item->quantity) / (1 + ($taxPercentage / 100));
        $item->tax = round($item->total - $totalWithoutTax, 6);
        $item->subtotal = $item->total - $item->tax + $item->discount;
    }
}
