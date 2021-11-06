<?php

namespace App\Helpers;

use App\Http\Resources\Api\V1\BrandResource;
use App\Http\Resources\Api\V1\CategoryResource;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\App;
use App\Helpers\Search\Solr;

class SearchHelper
{
    public function searchBrand($term)
    {
        $term = $this->sanitize($term);
        $term = $this->escapeTerm($term);
        $brands = Brand::where("name", "like", "%$term%")
            ->limit(20)->get();
        return BrandResource::collection($brands);
    }

    public function searchCategory($term)
    {
        $term = $this->sanitize($term);
        $term = $this->escapeTerm($term);
        $categories = Category::where("name", "like", "%$term%")
            ->limit(20)->get();
        return CategoryResource::collection($categories);
    }

    /*public function searchStores($request)
    {
        $term = $request->keyword;
        $term = $this->sanitize($term);
        $term = $this->escapeTerm($term);
        $lat = $request->has('latitude') ? $request->latitude : false;
        $lng = $request->has('longitude') ? $request->longitude : false;
        $isOutstandingRequired = true;
        $results = $this->searchStoreWithKeyword($term, $lat, $lng, $isOutstandingRequired);
        //dd($results->getDebug());
        $storeResults = empty($results->getData()['response']['docs']) ? [] : $results->getData()['response']['docs'];
        $suggestions = [];
        if (!empty($results->getSpellCheck()) && !empty($results->getSpellCheck()->getCollations())) {
            $collations = $results->getSpellCheck()->getCollations();
            $keyword = $term;
            foreach ($collations as $collation) {
                foreach ($collation->getCorrections() as $input => $correction) {
                    $suggestions[] = $correction;
                    $keyword = str_replace($input, $correction, $keyword);
                }
            }
            if(strcmp($keyword, $term) != 0) {
                $newResults = $this->searchStoreWithKeyword($keyword, $lat, $lng, $isOutstandingRequired);
                $newStores = empty($newResults->getData()['response']['docs']) ? [] : $newResults->getData()['response']['docs'];
                if (!empty($newStores)) {
                    $storeResults = array_merge($storeResults, $newStores);
                }
            }
        }

        $stores = collect();
        $storeIDs = array_column($storeResults, "store_id");
        if(!empty($storeIDs)) {
          $stores = Store::whereIn('id', $storeIDs)
                      ->with('users', 'beat', 'creditLimit')
                      ->get();
        }

        return $stores;
    }*/

    public function searchProduct($request)
    {
        $term = $request->keyword;
        $term = $this->sanitize($term);
        $term = $this->escapeTerm($term);
        // $include_out_of_stock = false;
        // if($request->has("include_out_of_stock"))
        //     $include_out_of_stock = $request->include_out_of_stock;
        // $results = $this->searchProductWithKeyword($request->store_id, $term, $include_out_of_stock);
        $results = $this->searchProductWithKeyword($request->store_id, $term);
        $productResults = empty($results->getData()['response']['docs']) ? [] : $results->getData()['response']['docs'];
        $suggestions = [];
        if (!empty($results->getSpellCheck()) && !empty($results->getSpellCheck()->getCollations())) {
            $collations = $results->getSpellCheck()->getCollations();
            $keyword = $term;
            foreach ($collations as $collation) {
                foreach ($collation->getCorrections() as $input => $correction) {
                    $suggestions[] = $correction;
                    $keyword = str_replace($input, $correction, $keyword);
                }
            }
            if(strcmp($keyword, $term) != 0) {
                $newResults = $this->searchProductWithKeyword($request->store_id, $keyword);
                $newProducts = empty($newResults->getData()['response']['docs']) ? [] : $newResults->getData()['response']['docs'];
                if (!empty($newProducts)) {
                    $productResults = array_merge($productResults, $newProducts);
                }
            }
        }

        $products = collect();
        $productIDs = array_column($productResults, "product_id");
        if(!empty($productIDs)) {
          $products = Product::whereIn('products.id', $productIDs)
                    ->withProductStore($request->store_id)->withInventory($request->store_id)
                      ->with('brand', 'category')
                      ->get();
        }
        return $products;
    }

    private function sanitize($term)
    {
        return trim($term);
    }

    public function escapeTerm($input)
    {
        $pattern = '/(\+|-|&&|\|\||!|\(|\)|\{|}|\[|]|\^|"|~|\*|\?|:|\/|\\\)/';
        return preg_replace($pattern, '\\\$1', $input);
    }

    private function searchProductWithKeyword($storeID, $q = false, /*$include_out_of_stock = false,*/ $page = 1, $rows = 20)
    {
          $solr = App::make(Solr::class);
          $solr->select(['product_id'])
              ->where('table_type', 'product')
              ->where('product_status', true)
              // ->where($storeID."_product_store_stock", $include_out_of_stock ? '[* TO *]': '[0.1 TO *]')
              ->where('product_store_ids', $storeID);

          if (!empty($q)) {
              $solr->where(function ($subSolr) use ($q) {
                  $subSolr->where('ft_product_suggest', '"'.$q.'"')->boost(20)
                      ->orwhere('ft_product_suggest_ws', '"'.$q.'"')->boost(50)
                      ->orWhere('product_name', '"'.$q.'"')->boost(100)
                      ->orWhere('product_barcode', '"'.$q.'"')->boost(100)
                      ->orWhere('product_barcode', '*'.$q.'*')->boost(50)
                      ->orWhere('ft_product_left_suggest', '"'.$q.'"')->boost(60)
                      ->orWhere('ft_product_name_en', '"'.$q.'"')->boost(70);
                      // ->orWhere('product_image', '*')->boost(100);
              });
          }

          if (empty($page)) {
              $page = 1;
          }

          $solr->spellcheck($q);

          return $solr->wherePage($page)
              ->take($rows)
              ->get();
    }

    /*private function searchStoreWithKeyword($q = false, $lat = false, $long = false, $outstanding=false, $page = 1, $rows = 20)
    {
          $solr = App::make(Solr::class);
          $solr->select(['store_id'])
              ->where('table_type', 'store')
              ->where('store_verified', true);
          if ($outstanding) {
            //$solr->where('-store_outstanding', 0);
            $solr->whereIn('store_status', [1, 2]);
          } else {
            $solr->where('store_status', 1);
          }

          if (!empty($q)) {
              $solr->where(function ($subSolr) use ($q) {
                  $subSolr->where('ft_store_suggest', '"'.$q.'"')->boost(20)
                      ->orwhere('ft_store_suggest_ws', '"'.$q.'"')->boost(50)
                      ->orWhere('store_name', '"'.$q.'"')->boost(100)
                      ->orWhere('ft_store_left_suggest', '"'.$q.'"')->boost(60)
                      ->orWhere('ft_store_name_en', '"'.$q.'"')->boost(70);
                  if (is_numeric($q) && strlen($q) >= 1) {
                    $subSolr->orWhere('store_id', '"'.$q.'"')->boost(100);
                  }
                  if (is_numeric($q) && strlen($q) >= 4) {
                    $subSolr->orWhere('ft_store_user_mobile', '*'.$q.'*')->boost(100);
                  }
              });
          }

          if (!empty($lat) && !empty($long)) {
            $solr->whereDistance('store_latlong', $lat, $long, 20);
                //->orderBy('geodist(store_latlong,'.$lat.','.$long.')', 'asc');
          }

          if (empty($page)) {
              $page = 1;
          }

          $solr->spellcheck($q);

          return $solr->wherePage($page)
              ->take($rows)
              ->get();
    }*/
}
