<?php

namespace App\Helpers\ProductFilters;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use App\Helpers\Search\Solr;
use Solarium\QueryType\Select\Query\Query;
use App\Helpers\ProductFilters\FacetParsers\BrandFacetParser;
use App\Helpers\SearchHelper;

class FilterHelper
{
    private $solr;

    public function __construct()
    {
        $this->solr = App::make(Solr::class);
    }

    public function getFilteredProducts($request, int $rows=15): array {
        $rows = $request->per_page ?? $rows;

        $client = $this->solr->getClient();

        $query = $client->createSelect();

        $query = $query->setRows($rows);

        if(isset($request->page) && $request->page > 1) {
            $query->setStart(($request->page-1)*$rows);
        }

        // ADD FACETS
        $query = $this->addFacetsToQuery($query);

        //ADD PARAMETERS IF MISSING
        if(($request->has('filters_for') && $request->has('filters_for_id'))) {
            if($request->filters_for === 'brand') {
                if (!($request->has('brandIds'))) {
                    $request->merge(['brandIds' => [$request->filters_for_id]]);
                }
            } elseif($request->filters_for === 'category') {
                if (!($request->has('categories'))) {
                    $request->merge(['categories' => [$request->filters_for_id]]);
                }
            } elseif($request->filters_for === 'collection') {
                if (!($request->has('collections'))) {
                    $request->merge(['collections' => [$request->filters_for_id]]);
                }
            } elseif($request->filters_for === 'tag') {
                if (!($request->has('tags'))) {
                    $request->merge(['tags' => [$request->filters_for_id]]);
                }
            }
        }

        // FILTERING
        $query = QueryBuilder::setQuery($query, $request);

        // SORTING
        $query = $this->applySortingQuery($query, $request);

        // SERACHING
        $searchHelper = new SearchHelper();
        $term = $request->keyword;
        $term = trim($searchHelper->escapeTerm($term));
        if(!empty($term)) {
          $query->createFilterQuery("product_name")->setQuery('product_name : *'.$term.'*');
        }

        // FETCH RESULT
        $result = $client->select($query);

        foreach ($result->getDocuments() as $product) {
            $productIds[] = (int) $product->product_id;
        }

        if(empty($request->filters_for) && empty($request->filters_for_id)) {
            if (!empty($request->headers) && !empty($request->header('X-VERSION')) && ($request->header('X-SOURCE') == 'android_app')) {
                $filters = [
                    $this->getBrandFilters($result, $request),
                    $this->getCategoryFilters($result, $request),
                ];
            } else {
                $filters = [
                    'brands' => BrandFacetParser::parse($result, $request),
                    'categories' => self::CategoryFacetParser($result, $request),
                    'categories_l2' => self::CategoryL2FacetParser($result, $request)
                ];
            }
        }

        // TODO: To be replaced by single query later
        if(($request->has('filters_for') && $request->has('filters_for_id'))) {
              if($request->filters_for === 'brand') {
                  $request->merge(['brandIds' => [$request->filters_for_id], 'brands' => [$request->filters_for_id], 'categoriesUnused' => $request->categories, 'categories' => [], 'brandsUnused' => $request->brands, 'brandIdsUnused' => $request->brandIds]);
              } elseif($request->filters_for === 'category') {
                  $request->merge(['categories' => [$request->filters_for_id], 'brandIdsUnused' => $request->brandIds, 'brandsUnused' => $request->brands, 'brandIds' => [], 'brands' => [], 'categoriesUnused' => $request->categories]);
              } elseif($request->filters_for === 'category_l2') {
                  $request->merge(['categories' => [$request->filters_for_id], 'brandIdsUnused' => $request->brandIds, 'brandsUnused' => $request->brands, 'brandIds' => [], 'brands' => [], 'categoriesUnused' => $request->categories]);
              } elseif($request->filters_for === 'collection') {
                  $categories = DB::select(DB::raw("select distinct(cl2.id) as id from niyoweb.category_l2 cl2, niyoweb.category_l1 cl1 , niyoweb.collections c, categories c2
where cl2.category_l1_id = cl1.id and cl1.collection_id = c.id and c.id = c2.id and c.id = $request->filters_for_id"));
                  $cl2categories = [];
                  foreach ($categories as $category) {
                    $cl2categories[] = $category->id;
                  }
                  $request->merge(['categories' => [], 'brandsUnused' => $request->brandIds, 'brandIds' => [], 'brands' => [], 'categoriesUnused' => $request->categories]);
              } elseif($request->filters_for === 'tag') {
                  $request->merge(['categories' => [], 'brandsUnused' => $request->brandIds, 'brandIds' => [], 'brands' => [], 'categoriesUnused' => $request->categories]);
              }
              $queryForFilters = QueryBuilder::setQuery($query, $request);
              $queryForFilters = $queryForFilters->setRows(0);
              $resultForFilters = $client->select($queryForFilters);
              if (!empty($request->headers) && !empty($request->header('X-VERSION')) && ($request->header('X-SOURCE') == 'android_app')) {
                  $filters = [
                      $this->getBrandFilters($resultForFilters, $request),
                      $this->getCategoryFilters($resultForFilters, $request),
                  ];
              } else {
                  $filters = [
                      'brands' => BrandFacetParser::parse($resultForFilters, $request),
                      'categories' => self::CategoryFacetParser($resultForFilters, $request),
                      'categories_l2' => self::CategoryL2FacetParser($result, $request)
                  ];
              }
		      }

        return [
            'count' => (int) $result->count(),
            'rows' => (int) $rows > $result->count() ? $result->count() : $rows,
            'currentPage' => (int) $request->page ?? 1,
            'numFound' => (int) $result->getNumFound(),
            'lastPage' => (int) number_format($result->getNumFound()/$rows),
            'productIds' => $productIds ?? [],
            'filters' => $filters ?? []
        ];
    }

    private function getBrandFilters($result, $request) {
        return ['name' => 'Brands',
               'key' => 'brand',
               'data' => BrandFacetParser::parse($result, $request)];
    }

    private function getCategoryFilters($result, $request) {
        return ['name' => 'Categories',
               'key' => 'category',
               'data' => self::CategoryFacetParser($result, $request)];
    }

    private function addFacetsToQuery(Query $query): Query {
        // $query->getFacetSet()->createFacetPivot('categories')->addFields('product_category_name,product_category_id')->setMinCount(1);
        $query->getFacetSet()->createFacetPivot('brands')->addFields('brand_name,brand_id')->setMinCount(1);
        $query->getFacetSet()->createFacetPivot('categories')->addFields('product_category_l2_name,product_category_l2_id')->setMinCount(1);
        $query->getFacetSet()->createFacetPivot('categories_l2')->addFields('product_category_l2_name,product_category_l2_id')->setMinCount(1);
        $query->getFacetSet()->createFacetPivot('collection')->addFields('product_category_name,product_category_id')->setMinCount(1);
        return $query;
	}


    private function applySortingQuery(Query $query, $request): Query {
        if($request->has('sort_by')) {
            if($request->sort_by === 'new')
                $query = $query->addSort('product_created_at', $query::SORT_DESC);
            elseif($request->sort_by === 'min_price')
                $query = $query->addSort($request->store_id.'_product_store_price', $query::SORT_ASC);
            elseif($request->sort_by === 'max_price')
                $query = $query->addSort($request->store_id.'_product_store_price', $query::SORT_DESC);
            elseif($request->sort_by === 'popular') // TODO: logic change
                $query = $query->addSort('total_orders', $query::SORT_DESC);
            elseif($request->sort_by === 'relevance') // TODO: logic change
                $query = $query->addSort('product_updated_at', $query::SORT_DESC);
        } else {
            $query = $query->addSort('product_created_at', $query::SORT_DESC);
        }
        return $query;
    }

    private static function CategoryFacetParser($result, $request) {
        $facet = $result->getFacetSet()->getFacet('categories');

        $categories = [];

        foreach ($facet as $pivot) {
            if(!empty($request->filters_for) && $request->filters_for === 'category')
                return [];

            $category_id = $pivot->getPivot()[0]->getValue();
            $category_name = $pivot->getValue();

            $selected = ($request->filled('categories') && in_array($category_id, $request->categories)) || ($request->filled('categoriesUnused') && in_array($category_id, $request->categoriesUnused));

            $categories[] = [
                'id' => (int) $category_id,
                'name' => $category_name,
                'active' => $selected,
                'slug' => str_slug($category_name),
                'icon' => null,
                'count' => $pivot->getCount(),
                'type' => 'category',
                'filter_key' => 'categories[]'
            ];
        }

        if(count($categories) < 2)
            return null;

        usort($categories, function($a, $b) {
            return $a['active'] < $b['active'];
        });

        return $categories;
    }

    private static function CategoryL2FacetParser($result, $request) {
        $facet = $result->getFacetSet()->getFacet('categories_l2');

        $categories = [];

        foreach ($facet as $pivot) {
            if(!empty($request->filters_for) && $request->filters_for === 'category_l2')
                return [];

            $category_id = $pivot->getPivot()[0]->getValue();
            $category_name = $pivot->getValue();

            $selected = ($request->filled('categories') && in_array($category_id, $request->categories)) || ($request->filled('categoriesUnused') && in_array($category_id, $request->categoriesUnused));

            $categories[] = [
                'id' => (int) $category_id,
                'name' => $category_name,
                'active' => $selected,
                'slug' => str_slug($category_name),
                'icon' => null,
                'count' => $pivot->getCount(),
            ];
        }

        if(count($categories) < 2)
            return null;

        usort($categories, function($a, $b) {
            return $a['active'] < $b['active'];
        });

        return $categories;
    }
}
