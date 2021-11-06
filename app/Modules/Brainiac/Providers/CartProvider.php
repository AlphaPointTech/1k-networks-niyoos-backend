<?php

namespace App\Modules\Brainiac\Providers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Expression;
use Illuminate\Support\Collection;
use App\Modules\Brainiac\Validator;
use App\Modules\Brainiac\Providers\Provider;

class CartProvider extends Provider
{
    private $cart;
    private array $extras;

    public function __construct(Cart $cart, array $extras)
    {
        $cart->loadMissing('items.product.tags');
        $this->cart = $cart;
        $this->extras = $extras;
    }

    public function getCart()
    {
        return $this->cart;
    }

    public function getExtras()
    {
        return $this->extras;
    }

    public function getCartItems(Collection $filters = null)
    {
        return $this->cart->items->filter(function ($item) use ($filters) {
            if ($item->source != CartItem::SOURCE_MANUAL) {
                return false;
            }
            if (!empty($filters)) {
                $provider = new CartItemProvider($this->cart, $item, $this->extras);
                $validator = new Validator();
                foreach ($filters as $attribute => $operators) {
                    if (!$this->isNumber($attribute)) {
                        $isValid = $validator->isValidAttribute($attribute, $filters, $provider);
                        if (!$isValid) {
                            return false;
                        }
                    }
                }
            }
            return true;
        });
    }

    public function medium()
    {
        return Expression::MEDIUM_CONSUMER;
    }

    public function device()
    {
        return $this->extras['device_id'] ?? '';
    }

    public function store()
    {
        return $this->cart->store_id;
    }

    public function customer()
    {
        return $this->cart->customer_id;
    }

    public function coupon()
    {
        return empty($this->cart->coupon) ? null : $this->cart->coupon->code;
    }

    public function total_quantity(Collection $filters)
    {
        return $this->getCartItems($filters)->sum('quantity');
    }

    public function total_amount(Collection $filters)
    {
        $total = $this->getCartItems($filters)->sum('total');
        return round($total, 0);
    }

    public function cart_quantity()
    {
        return $this->getCartItems()->sum('quantity');
    }

    public function cart_amount()
    {
        $total = $this->getCartItems()->sum('total');
        return $total;
    }

    public function tag()
    {
        $tags = [];
        foreach ($this->getCartItems() as $item) {
            $tags = array_merge($tags, $item->product->tags->pluck('id')->toArray());
        }
        return array_values(array_unique($tags));
    }

    public function brand()
    {
        $products = $this->getCartItems()->pluck('product')->flatten();
        $brands = $products->pluck('brand_id')->toArray();
        return array_values(array_unique($brands));
    }

    public function category()
    {
        $products = $this->getCartItems()->pluck('product')->flatten();
        $categories = $products->pluck('category_id')->toArray();
        return array_values(array_unique($categories));
    }

    public function group()
    {
        $products = $this->getCartItems()->pluck('product')->flatten();
        $groups = $products->pluck('group_id')->toArray();
        return array_values(array_unique($groups));
    }
}
