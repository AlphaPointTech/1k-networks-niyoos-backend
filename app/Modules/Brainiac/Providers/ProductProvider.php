<?php

namespace App\Modules\Brainiac\Providers;

use App\Models\Product;
use App\Modules\Brainiac\Providers\Provider;
use App\Models\Expression;

class ProductProvider extends Provider
{
    private $storeId;
    private $customerId;
    private $productObj;

    public function __construct(Product $product, $data)
    {
        $this->productObj = $product;
        $this->storeId = $data['store_id'];
        $this->customerId = $data['customer_id'];
    }

    public function getProduct()
    {
        return $this->productObj;
    }

    public function store()
    {
        return $this->storeId;
    }

    public function customer()
    {
        return $this->customerId;
    }

    public function product()
    {
        return $this->productObj->id;
    }

    public function brand()
    {
        return $this->productObj->brand_id;
    }

    public function category()
    {
        return $this->productObj->category_id;
    }

    public function group()
    {
        return $this->productObj->group_id;
    }

    public function tag()
    {
        return $this->productObj->tags->pluck('id')->toArray();
    }

    public function price()
    {
        return $this->productObj->dynamic_price;
    }

    public function mrp()
    {
        return $this->productObj->mrp;
    }

    public function quantity()
    {
        return 1;
    }

    public function medium()
    {
        return Expression::MEDIUM_CONSUMER;
    }
}
