<?php

namespace App\Services\RapidCart;

use App\Exceptions\ServiceException;
use App\Models\Cart;
use Ramsey\Uuid\Uuid;
use App\Models\Coupon;
use App\Models\CartItem;
use App\Services\Service;
use App\Models\CustomerAddress;
use App\Models\CartItemDiscount;
use App\Models\Order;
use App\Modules\Brainiac\RuleEngine;
use Illuminate\Database\Eloquent\Collection;
use App\Modules\Brainiac\Providers\CartProvider;
use App\Modules\Brainiac\Processors\CartProcessor;
use App\Modules\Brainiac\Processors\CartItemsProcessor;
use Illuminate\Support\Facades\DB;

class CartService extends Service
{
    public function fresh(string $storeId, string $customerId)
    {
        //TODO: Set all the parameters required. DO NOT SAVE
        $cart = new Cart();
        $cart->id = Uuid::uuid4();
        $cart->store_id = $storeId;
        $cart->customer_id = $customerId;
        $cart->setRelation('items', new Collection([]));
        return $cart;
    }

    public function setCoupon(Cart $cart, MetaDto $metaDto, ?string $code)
    {
        $coupon = null;
        $cart->coupon()->disassociate();
        if (!empty($code)) {
            $coupon = Coupon::where('code', $code)->active()->first();
            if (empty($coupon)) {
                throw new ServiceException("Sorry, This coupon is currently not valid for the items in your cart.");
            }
            $cart->coupon()->associate($coupon);
        }
        $this->build($cart, $metaDto);
        if (!empty($coupon) && $cart->coupon_id != $coupon->id) {
            $cart->error = "Sorry, This coupon is currently not valid for the items in your cart.";
        }
        return $cart;
    }

    public function setShipping(Cart $cart, MetaDto $metaDto, string $mode, ?string $addressId)
    {
        $cart->shippingAddress()->disassociate();
        //TODO: Add a check for deliverability
        if ($mode == Cart::SHIPPING_MODE_DELIVERY && !empty($addressId)) {
            $address = CustomerAddress::where('id', $addressId)
                ->where('customer_id', $cart->customer_id)->first();
            if (empty($address)) {
                throw new ServiceException("Invalid Address");
            }
            $cart->shippingAddress()->associate($address);
        }
        $cart->save();
        $cart->valid = true;
    }

    public function build(Cart $cart, MetaDto $metaDto)
    {
        $items = $cart->items->reject(fn ($item) => $item->source == CartItem::SOURCE_OFFER);
        $items->transform(fn ($item) => $item->setRelation('discounts', collect([])));
        $cart->setRelation('items', $items);
        //TODO: Eager load everything needed to build the cart moving forward
        $cart->loadMissing('coupon', 'items');
        $cart->items->load(['product' => function ($query) use ($cart) {
            $query->withProductStore($cart->store_id)->with('taxGroup.taxes');
        }]);
        $products = new Collection($cart->items->pluck('product'));
        //TODO: Replace array with DTO
        $extra = ['store_id' => $cart->store_id, 'customer_id' => $cart->customer_id];
        RuleEngine::processProductsPricing($products, $extra);
        $this->compute($cart);
        //TODO: Move Provider creation inside processor constructor
        $cartProvider = new CartProvider($cart, ['device_id' => $metaDto->deviceId]);
        $cartItemsProcessor = new CartItemsProcessor($cartProvider);
        $cartItemsProcessor->execute();
        $this->compute($cart);
        $cartProcessor = new CartProcessor($cartProvider);
        $cartProcessor->execute();
        $this->compute($cart);
        $this->persist($cart);
        $this->validate($cart);
    }

    private function compute(Cart $cart)
    {
        $cart->subtotal = $cart->tax = $cart->discount = $cart->total = $cart->rounded = 0;
        foreach ($cart->items as $item) {
            (new CartItemService())->compute($item);
            $cart->subtotal += $item->subtotal;
            $cart->tax += $item->tax;
            $cart->discount += $item->discount;
            $cart->total += $item->total;
        }
        $cart->subtotal = round($cart->subtotal, 6);
        $cart->tax = round($cart->tax, 6);
        $cart->discount = round($cart->discount, 6);
        $cart->total = round($cart->total, 6);
        $cart->rounded = round($cart->total, 0) - $cart->total;
        $cart->total = $cart->total + $cart->rounded;
    }

    private function sanitize(Cart $cart)
    {
        //This function cleans up the cart to persist
        if (!empty($cart->coupon)) {
            $hasApplicableItem = $cart->items->contains(function ($item) use ($cart) {
                return $item->discounts->contains(function ($discount) use ($cart) {
                    return $discount->rule_id == $cart->coupon->rule_id;
                });
            });
            if (!$hasApplicableItem) {
                $cart->coupon()->disassociate();
            }
        }
    }

    private function persist(Cart $cart)
    {
        $this->sanitize($cart);
        $itemIds = $cart->items->pluck('id')->toArray();
        $discounts = $cart->items->pluck('discounts')->flatten();
        DB::transaction(function () use ($cart, $itemIds, $discounts) {
            CartItem::where('cart_id', $cart->id)->whereNotIn('id', $itemIds)->delete();
            $cart->save();
            if ($cart->items->isNotEmpty()) {
                CartItemDiscount::whereIn('cart_item_id', $itemIds)->delete();
                $fields = ['mrp', 'price', 'quantity', 'subtotal', 'discount', 'tax', 'total'];
                CartItem::upsert($cart->items->map->getAttributes()->toArray(), [], $fields);
                if ($discounts->isNotEmpty()) {
                    CartItemDiscount::insert($discounts->map->getAttributes()->toArray());
                }
            }
        });
        $cart->unsetRelations();
        $cart->refresh();
        $cart->load('coupon', 'shippingAddress', 'items.product.brand', 'items.product.category', 'store.storeParam');
    }

    private function validate(Cart $cart)
    {
        $cart->valid = true;
        $cart->loadMissing('items.product');
        $products = new Collection($cart->items->pluck('product'));
        //TODO: Check how this can be moved to model or be replaced with "withInventory" scope
        $products->loadSum(['inventories' => function ($builder) use ($cart) {
            $builder->active()->where('store_id', $cart->store_id);
        }], 'quantity');
        foreach ($cart->items as $item) {
            //TODO: Handle free items since their inventory will be checked separately from parent
            //Also, discuss what to do if inventory is low just for providing free items
            if ($item->source == CartItem::SOURCE_MANUAL) {
                $stock = $item->product->inventories_sum_quantity ?? 0;
                if ($item->product->status == 0 || $stock < $item->quantity) {
                    $item->error = $stock <= 0 ? "Item Out of Stock" : "Maximum $stock can be ordered";
                    $cart->error = "Out of stock items present";
                    $cart->valid = false;
                }
            }
        }
    }

    public function destroy(Cart $cart, Order $order)
    {
        Cart::where('id', $cart->id)->update(['order_id' => $order->id]);
        //Handle below code with valid attribute
        // $cart->order_id = $order->id;
        // $cart->save();
    }
}
