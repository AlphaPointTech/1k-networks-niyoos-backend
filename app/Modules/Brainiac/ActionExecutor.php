<?php

namespace App\Modules\Brainiac;

use App\Models\Action;
use App\Models\Rule;
use App\Models\CartItem;
use App\Models\CartItemDiscount;
use App\Modules\Brainiac\Providers\CartProvider;
use App\Modules\Brainiac\Providers\CartItemProvider;
use App\Modules\Brainiac\Providers\ProductProvider;
use App\Services\RapidCart\CartItemService;
use Ramsey\Uuid\Uuid;

class ActionExecutor
{
    public function onCart(Rule $rule, CartProvider $provider)
    {
        $cart = $provider->getCart();
        foreach ($rule->actions as $action) {
            if ($action->type == Action::TYPE_FREE) {
                $freeItem = $this->getFreeItem($action, $cart->store_id, 1, $cart);
                if (!empty($freeItem)) {
                    $cart->items->push($freeItem);
                    if ($action->stop) {
                        break;
                    }
                }
            } else {
                $attributes = $rule->attributes;
                $total = $provider->total_amount($attributes);
                $discount = $this->getDiscount($action, $total, 1);
                $provider->getCartItems($attributes)->each(function ($item) use ($rule, $total, $discount) {
                    $itemDiscount = ($item->total / $total) * $discount;
                    $cartItemDiscount = new CartItemDiscount();
                    $cartItemDiscount->id = Uuid::uuid4();
                    $cartItemDiscount->cart_item_id = $item->id;
                    $cartItemDiscount->value = $itemDiscount;
                    $cartItemDiscount->rule()->associate($rule);
                    $item->discounts->push($cartItemDiscount);
                });
                if ($action->stop) {
                    break;
                }
            }
        }
    }

    public function onItem(Rule $rule, CartItemProvider $provider)
    {
        $cart = $provider->getCart();
        $item = $provider->getCartItem();
        foreach ($rule->actions as $action) {
            if ($action->type == Action::TYPE_FREE) {
                $freeItem = $this->getFreeItem($action, $cart->store_id, $item->quantity, $item);
                if (!empty($freeItem)) {
                    $cart->items->push($freeItem);
                    if ($action->stop) {
                        break;
                    }
                }
            } else {
                $discount = $this->getDiscount($action, $item->price, $item->quantity);
                $cartItemDiscount = new CartItemDiscount();
                $cartItemDiscount->id = Uuid::uuid4();
                $cartItemDiscount->cart_item_id = $item->id;
                $cartItemDiscount->value = $discount;
                $cartItemDiscount->rule()->associate($rule);
                $item->discounts->push($cartItemDiscount);
                if ($action->stop) {
                    break;
                }
            }
        }
    }

    public function onProduct(Rule $rule, ProductProvider $provider)
    {
        $product = $provider->getProduct();
        foreach ($rule->actions as $action) {
            if ($rule->type == Rule::TYPE_PRICING) {
                $dynamicPrice = $this->getDynamicPrice($action, $product->mrp);
                $product->rule_price = $dynamicPrice;
                $product->pricing_rule = $rule;
                break;
            } else if ($rule->type == Rule::TYPE_PRODUCT && $action->type != Action::TYPE_FREE) {
                $discount = $this->getDiscount($action, $product->price, 1);
                $product->discount += $discount;
                $product->appliedRules->push($rule);
                if ($action->stop) {
                    break;
                }
            }
        }
    }

    private function getDynamicPrice(Action $action, float $mrp)
    {
        $dynamicPrice = $mrp;
        switch ($action->type) {
            case Action::TYPE_MARGIN_FLAT:
                $dynamicPrice = $mrp - $action->value;
                break;

            case Action::TYPE_MARGIN_PERCENTAGE:
                $dynamicPrice = $mrp - ($action->value * $mrp) / 100;
                break;

            case Action::TYPE_NEW_PRICE:
                $dynamicPrice = $action->value;
                break;
        }
        return $dynamicPrice;
    }

    private function getDiscount(Action $action, float $price, float $quantity)
    {
        $discount = 0;
        $discountQuantity = $quantity - ($quantity % $action->step);
        switch ($action->type) {
            case ACTION::TYPE_PERCENTAGE:
                $discount = ($action->value * $price / 100) * $discountQuantity;
                break;

            case ACTION::TYPE_FLAT:
                $discount = $action->value;
                break;

            case ACTION::TYPE_FLAT_PER_ITEM:
                $discount = $action->value * $discountQuantity;
                break;

            case ACTION::TYPE_NEW_PRICE:
                $discountQuantity = min($discountQuantity, $action->max ?? PHP_INT_MAX);
                $discount = ($price - $action->value) * $discountQuantity;
                break;
        }

        if ($action->type != ACTION::TYPE_NEW_PRICE) {
            $discount = min($discount, $action->max ?? PHP_INT_MAX);
        }
        $discount = max(0, $discount);

        return $discount;
    }

    private function getFreeItem(Action $action, string $storeId, float $totalQuantity, $parent)
    {
        $freeQuantity = floor($totalQuantity / $action->step) * $action->quantity;
        $freeQuantity = min($freeQuantity, $action->max ?? PHP_INT_MAX);
        $product = $action->product ?? $parent->product ?? null;
        if ($freeQuantity > 0 && !empty($product)) {
            $product->loadSum(['inventories' => function ($builder) use ($storeId) {
                $builder->active()->where('store_id', $storeId);
            }], 'quantity');
            $stock = $product->inventories_sum_quantity ?? 0;
            if ($parent instanceof CartItem && $parent->product->id == $product->id) {
                $stock = $stock - $totalQuantity;
            }
            /**
             * TODO: Additional Inventory Checks
             * 1. Free Item by cart rule is also present as normal item in cart.
             * 2. Free Item by product rule is different from the source product
             * but the free product is also already present as normal item in cart
             */
            if ($stock >= $freeQuantity) {
                $itemService = new CartItemService();
                $cartId = $parent instanceof CartItem ? $parent->cart_id : $parent->id;
                $freeItem = $itemService->fresh($product, $cartId);
                $freeItem->price = $product->dynamic_price;
                $freeItem->quantity = $freeQuantity;
                $freeItem->source = CartItem::SOURCE_OFFER;
                $freeItem->parent_id = $parent instanceof CartItem ? $parent->id : null;

                $cartItemDiscount = new CartItemDiscount();
                $cartItemDiscount->id = Uuid::uuid4();
                $cartItemDiscount->cart_item_id = $freeItem->id;
                $cartItemDiscount->rule_id = $action->rule_id;
                $cartItemDiscount->value = ($product->dynamic_price * $freeQuantity) - $action->value;

                $freeItem->setRelation('discounts', collect([$cartItemDiscount]));
                return $freeItem;
            }
        }
        return null;
    }
}
