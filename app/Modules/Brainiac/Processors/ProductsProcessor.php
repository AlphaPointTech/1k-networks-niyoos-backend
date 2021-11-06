<?php

namespace App\Modules\Brainiac\Processors;

use App\Models\Rule;
use App\Models\Expression;
use App\Modules\Brainiac\Validator;
use App\Modules\Brainiac\ActionExecutor;
use App\Modules\Brainiac\Providers\ProductProvider;
use App\Modules\Brainiac\Providers\ProductsProvider;

class ProductsProcessor extends Processor
{
    private $provider;

    public function __construct(ProductsProvider $provider)
    {
        $this->provider = $provider;
    }

    protected function getType()
    {
        return Rule::TYPE_PRODUCT;
    }

    protected function setQuery($baseRulesQuery)
    {
        $provider = $this->provider;
        $baseRulesQuery->isUnderTotalLimit()
            ->isUnderUserLimit($provider->get(Expression::NAME_CUSTOMER))
            ->isUnderStoreLimit($provider->get(Expression::NAME_STORE))
            ->where('mode', Rule::MODE_AUTO);
    }

    protected function setCondition($conditionQuery)
    {
        $provider = $this->provider;
        $products = $provider->getproducts();
        $conditionQuery->whereValid('store', $provider->get(Expression::NAME_STORE))
            ->whereValid('medium', $provider->get(Expression::NAME_MEDIUM));
        $conditionQuery->where(function ($subQuery) use ($provider, $products) {
            foreach ($products as $product) {
                $data = [
                    'store_id' => $provider->store(),
                    'customer_id' => $provider->customer()
                ];
                $productProvider = new ProductProvider($product, $data);
                $subQuery->orWhere(function ($productQuery) use ($productProvider) {
                    $productQuery->whereValid('product', $productProvider->get(Expression::NAME_PRODUCT))
                        ->whereValid('brand', $productProvider->get(Expression::NAME_BRAND))
                        ->whereValid('category', $productProvider->get(Expression::NAME_CATEGORY))
                        ->whereValid('tag', $productProvider->get(Expression::NAME_TAG))
                        ->whereValid('price', $productProvider->get(Expression::NAME_PRICE));
                });
            }
        });
    }

    protected function apply($rules)
    {
        $provider = $this->provider;
        $products = $provider->getProducts();
        foreach ($products as $product) {
            // Reset Discount for Recalculation
            $product->discount = 0;
            $product->appliedRules = collect([]);
            $data = [
                'store_id' => $provider->store(),
                'customer_id' => $provider->customer()
            ];
            $productProvider = new ProductProvider($product, $data);
            foreach ($rules as $rule) {
                if (Validator::isValid($rule, $productProvider)) {
                    $actionExecutor = new ActionExecutor();
                    $actionExecutor->onProduct($rule, $productProvider);
                    if ($rule->stop == 1) {
                        break;
                    }
                }
            }
        }
    }
}
