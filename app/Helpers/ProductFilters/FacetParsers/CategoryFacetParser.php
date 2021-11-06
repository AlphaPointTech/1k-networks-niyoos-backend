<?php

namespace App\Helpers\ProductFilters\FacetParsers;

use Solarium\QueryType\Select\Result\Result;

class CategoryFacetParser {

    public static function parse(Result $result, $request): array {

        /*$facet = $result->getFacetSet()->getFacet('categories');

        $collections = [];

        foreach ($facet as $pivot) {
            if(!empty($request->filters_for) && $request->filters_for === 'categories')
                return [];

            $categoryParts = explode('#', $pivot->getValue());

            $selected = ($request->filled('categories') && in_array($categoryParts[0], $request->collections)) || ($request->filled('categoriesUnused') && in_array($categoryParts[0], $request->collectionsUnused));

            $collections[] = [
                'id' => (int) $categoryParts[0],
                'name' => $categoryParts[1],
                'active' => $selected,
                'slug' => str_slug($categoryParts[1]),
                'icon' => null,
                'count' => $pivot->getCount(),
            ];
        }

        usort($collections, function($a, $b) {
            return $a['active'] < $b['active'];
        });

        return $collections;*/
    }
}
