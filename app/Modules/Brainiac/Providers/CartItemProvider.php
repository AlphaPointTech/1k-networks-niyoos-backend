<?php

namespace App\Modules\Brainiac\Providers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Expression;
use App\Modules\Brainiac\Providers\Provider;

class CartItemProvider extends Provider
{
    private $cart;
    private $cartItem;
    private array $extras;

    public function __construct(Cart $cart, CartItem $cartItem, array $extras)
    {
        $cartItem->loadMissing('product');
        $this->cart = $cart;
        $this->cartItem = $cartItem;
        $this->extras = $extras;
    }

    public function getCartItem()
    {
        return $this->cartItem;
    }

    public function getCart()
    {
        return $this->cart;
    }

    public function store()
    {
        return $this->cart->store_id;
    }

    public function medium()
    {
        return Expression::MEDIUM_CONSUMER;
    }

    public function device()
    {
        return $this->extras['device_id'] ?? '';
    }

    public function product()
    {
        return $this->cartItem->product->id;
    }

    public function brand()
    {
        return $this->cartItem->product->brand_id;
    }

    public function category()
    {
        return $this->cartItem->product->category_id;
    }

    public function group()
    {
        return $this->cartItem->product->group_id;
    }

    public function tag()
    {
        return $this->cartItem->product->tags->pluck('id')->toArray();
    }

    public function price()
    {
        return $this->cartItem->price;
    }

    public function mrp()
    {
        return $this->cartItem->mrp;
    }

    public function quantity()
    {
        return $this->cartItem->quantity;
    }
}
