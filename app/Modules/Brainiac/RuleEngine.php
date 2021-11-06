<?php

namespace App\Modules\Brainiac;

use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Expression;
use App\Models\Product;
use App\Models\Rule;
use Illuminate\Database\Eloquent\Collection;
use App\Modules\Brainiac\Providers\ProductsProvider;
use App\Modules\Brainiac\Processors\PricingProcessor;
use App\Modules\Brainiac\Processors\ProductsProcessor;
use App\Modules\Brainiac\Providers\CartItemProvider;
use App\Modules\Brainiac\Providers\CartProvider;
use App\Services\RapidCart\MetaDto;

class RuleEngine
{
    public static function isValidCoupon(Cart $cart, Coupon $coupon, MetaDto $metaDto)
    {
        $rule = Rule::isActive()->with('expressions')
            ->where('id', $coupon->rule_id)->isUnderTotalLimit()
            ->isUnderUserLimit($cart->customer->id)
            ->isUnderStoreLimit($cart->store->id)->first();

        if (!empty($rule)) {
            $extras = ['device_id' => $metaDto->deviceId];
            $provider = new CartProvider($cart, $extras);
            if ($rule->type == Rule::TYPE_ORDER && Validator::isValid($rule, $provider)) {
                return true;
            } else if ($rule->type == Rule::TYPE_PRODUCT) {
                foreach ($cart->items as $item) {
                    $itemProvider = new CartItemProvider($cart, $item, $extras);
                    if (Validator::isValid($rule, $itemProvider)) {
                        return true;
                    }
                }
            }
        }
        return false;
    }

    public static function getPosValidRules($storeId, $perPage)
    {
        return Rule::isActive()->where('mode', Rule::MODE_AUTO)
            ->whereIn('type', [Rule::TYPE_PRODUCT, Rule::TYPE_ORDER])
            ->isUnderTotalLimit()->isUnderStoreLimit($storeId)
            ->with('expressions', 'product')
            ->whereValid('medium', Expression::MEDIUM_POS)
            ->paginate($perPage);
    }

    public static function getCoupons($customerId, $storeId)
    {
        return Coupon::visible()->active()->forCustomer($customerId)->with('rule')
            ->whereHas('rule', function ($ruleQuery) use ($customerId, $storeId) {
                $ruleQuery->isActive()
                    ->isUnderTotalLimit()
                    ->isUnderUserLimit($customerId)
                    ->isUnderStoreLimit($storeId);
            })->get();
    }

    public static function processProduct(Product $product, array $data)
    {
        $products = collect([$product]);
        self::processProducts($products, $data);
    }

    public static function processProducts(Collection $products, array $data)
    {
        if ($products->isNotEmpty()) {
            $provider = new ProductsProvider($products, $data);
            $productsProcessor = new ProductsProcessor($provider);
            $productsProcessor->execute();
        }
    }

    public static function processProductPricing(Product $product, array $data)
    {
        $products = collect([$product]);
        self::processProductsPricing($products, $data);
    }

    public static function processProductsPricing(Collection $products, array $data)
    {
        if ($products->isNotEmpty()) {
            $provider = new ProductsProvider($products, $data);
            $pricingProcessor = new PricingProcessor($provider);
            $pricingProcessor->execute();
        }
    }
}
