<?php

namespace App\Http\Controllers\Api\Customer\V1;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Customer\V1\Cart\AddItemRequest;
use App\Http\Requests\Api\Customer\V1\Cart\CouponRequest;
use App\Http\Requests\Api\Customer\V1\Cart\ShippingRequest;
use App\Http\Requests\Api\Customer\V1\Cart\UpdateItemRequest;
use App\Models\Cart;
use App\Services\RapidCart\CartService;
use App\Services\RapidCart\CartItemService;
use App\Http\Resources\Api\Customer\V1\CartResource;
use App\Http\Requests\Api\Customer\V1\Cart\ViewRequest;
use App\Services\RapidCart\MetaDto;

class CartController extends Controller
{
    private function fetch(string $storeId, bool $strict = false)
    {
        $customer = Auth::guard('customer')->user();
        $cart = Cart::with('items', 'store.storeParam')->where('customer_id', $customer->id)
            ->where('store_id', $storeId)->whereNull('order_id')->first();
        if (empty($cart) && !$strict) {
            $cartService = new CartService();
            $cart = $cartService->fresh($storeId, $customer->id);
        }
        return $cart;
    }

    public function get(ViewRequest $request)
    {
        $cart = $this->fetch($request->store_id, true);
        if (!empty($cart) && $cart->items->isNotEmpty()) {
            $metaDto = MetaDto::from($request);
            $cartService = new CartService();
            $cartService->build($cart, $metaDto);
            return new CartResource($cart);
        }
        return ['data' => null];
    }

    public function add(AddItemRequest $request)
    {
        $cart = $this->fetch($request->store_id);
        $itemService = new CartItemService();
        $metaDto = MetaDto::from($request);
        $itemService->upsert($cart, $metaDto, $request->product_id, $request->quantity, true);
        return new CartResource($cart);
    }

    public function update(UpdateItemRequest $request)
    {
        $cart = $this->fetch($request->store_id);
        $itemService = new CartItemService();
        $metaDto = MetaDto::from($request);
        $itemService->upsert($cart, $metaDto, $request->product_id, $request->quantity, false);
        return $cart->items->isNotEmpty() ? new CartResource($cart) : ['data' => null];
    }

    public function setCoupon(CouponRequest $request)
    {
        $cart = $this->fetch($request->store_id);
        $cartService = new CartService();
        $metaDto = MetaDto::from($request);
        $cartService->setCoupon($cart, $metaDto, $request->coupon);
        return new CartResource($cart);
    }

    public function setShipping(ShippingRequest $request)
    {
        $cart = $this->fetch($request->store_id);
        $cartService = new CartService();
        $metaDto = MetaDto::from($request);
        $cartService->setShipping($cart, $metaDto, $request->mode, $request->address_id);
        return new CartResource($cart);
    }
}
