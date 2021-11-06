<?php

namespace App\Modules\Brainiac\Providers;

use App\Models\Expression;
use App\Modules\Brainiac\Providers\Provider;
use Illuminate\Support\Collection;

class ProductsProvider extends Provider
{
    private $storeId;
    private $customerId;
    private $products;

    public function __construct(Collection $products, $data)
    {
        $products->loadMissing('tags');
        $this->products = $products;
        $this->storeId = $data['store_id'];
        $this->customerId = $data['customer_id'];
    }

    public function getProducts()
    {
        return $this->products;
    }

    public function store()
    {
        return $this->storeId;
    }

    public function customer()
    {
        return $this->customerId;
    }

    public function medium()
    {
        return Expression::MEDIUM_CONSUMER;
    }

    public function product()
    {
        return $this->products->pluck('id')->toArray();
    }

    public function brand()
    {
        $brands = $this->products->pluck('brand_id')->toArray();
        return array_values(array_unique($brands));
    }

    public function category()
    {
        $categories = $this->products->pluck('category_id')->toArray();
        return array_values(array_unique($categories));
    }

    public function group()
    {
        $groups = $this->products->pluck('group_id')->toArray();
        return array_values(array_unique($groups));
    }

    public function tag()
    {
        $tags = [];
        foreach ($this->products as $product) {
            $tags = array_merge($tags, $product->tags->pluck('id')->toArray());
        }
        return array_values(array_unique($tags));
    }

    public function price()
    {
        return 0;
    }

    public function quantity()
    {
        return 1;
    }
}
