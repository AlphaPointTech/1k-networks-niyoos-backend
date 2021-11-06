<?php

namespace App\Helpers\ProductFilters;
use Solarium\QueryType\Select\Query\Query;

class QueryBuilder
{
    public static function setQuery(Query $query, $request): Query {
        // Default Queries
        $queries[] = '(table_type:product)';
        $queries[] = '(product_status:true)';
        $queries[] = '(product_created_at:[* TO NOW])';
        $queries[] = '(product_store_ids:'.$request->store_id.')';
        $queries[] = '('.$request->store_id.'_product_store_stock:[0.1 TO *])';
        $queries[] = '('.$request->store_id.'_product_store_price:[0.01 TO *])';

        if($request->filled('collections') && !empty($request->collections)) {
            $queries[] = self::collectionQuery($request->collections);
        }

        if($request->filled('categories') && !empty($request->categories)) {
            $queries[] = self::categoriesQuery($request->categories);
        }

        if($request->filled('brandIds') && !empty($request->brandIds)) {
            $queries[] = self::brandsQuery($request->brandIds);
        }

        if($request->filled('tags') && !empty($request->tags)) {
            $queries[] = self::tagsQuery($request->tags);
        }

        return $query->setQuery(implode(' AND ', $queries));
    }

    private static function brandsQuery(array $brandIds): string {
        $brandIdsWithKey = array_map(function ($brandId) {
            return 'brand_id:'.$brandId;
        }, $brandIds);
        $BrandParentIdsWithKey = array_map(function ($brandId) {
            return 'brand_parent_id:'.$brandId;
        }, $brandIds);
        return '('.implode(' OR ', array_merge($brandIdsWithKey, $BrandParentIdsWithKey)).')';
    }

    private static function categoriesQuery(array $category_ids): string {
        $collectionIdsWithKey = array_map(function ($category_id) {
            return 'product_category_l2_id:'.$category_id;
        }, $category_ids);
        return '('.implode(' OR ', $collectionIdsWithKey).')';
    }

    private static function collectionQuery(array $collections): string {
        $collectionIdsWithKey = array_map(function ($collection) {
            return 'product_category_id:'.$collection;
        }, $collections);
        return '('.implode(' OR ', $collectionIdsWithKey).')';
    }

    private static function tagsQuery(array $collections): string {
        $tagIdsWithKey = array_map(function ($collection) {
            return 'product_tag_ids:'.$collection;
        }, $collections);
        return '('.implode(' OR ', $tagIdsWithKey).')';
    }
}
