<?php

namespace App\Services;

use App\Models\AppComponent\AppComponentUnit;
use App\Services\Service;
use App\Models\AppComponent\AppComponent;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

// 14106

class AppComponentService extends Service
{
    public function create($request) {
        AppComponent::create([
            'name' => $request->name,
            'slug' => str_slug($request->name),
            'type' => $request->type ?? AppComponent::TYPE_GRID,
            'page' => $request->page ?? AppComponent::PAGE_HOME,
            'rows' => $request->rows ?? 1,
            'columns' => $request->columns ?? 1,
            'orientation' => $request->orientation ?? 'vertical',
            'order' => AppComponent::latest()->first()->id,
            'store_id' => $request->store_id ?? null,
            'duration' => $request->duration ?? null,
            'active' => empty($request->active) ? 0 : $request->active,
            'valid_from' => $request->valid_from,
            'valid_to' => $request->valid_to,
        ]);
    }

    public function update($request, $id) {
        $component = AppComponent::where('id', $id)->first();

        $component->update([
            'name' => $request->name,
            'slug' => str_slug($request->name),
            'type' => $request->type,
            'page' => $request->page,
            'rows' => $request->rows,
            'columns' => $request->columns,
            'orientation' => $request->orientation ?? 'vertical',
            'order' => $component->order ?? AppComponent::latest()->first()->id,
            'store_id' => $request->store_id ?? null,
            'duration' => $request->duration ?? null,
            'active' => empty($request->active) ? 0 : $request->active,
            'valid_from' => $request->valid_from,
            'valid_to' => $request->valid_to,
        ]);
    }

    public function delete($id) {
        $component = AppComponent::find($id);
        $component->units()->delete();
        $component->delete();
    }

    public function getComponents(string $page,$request) {
        $storeID = $request->store_id;
        $locale = app()->getLocale();
        // $cacheKey = 'app_components_'.$locale.'_'.$page.'_'.$storeID;
        // $cacheTime = 300; // - In Seconds
        $forceBannerID = [30, 31];
        $appUpdateBannerID = 62;
        // $Mall1KBannerID = 57;
        // $referralBannerID = 58;

        $componentsQuery = AppComponent::active()->where([
                'store_id' => $storeID,
                'active' => 1
            ])->orWhere('store_id', '=', null)->valid()->page($page)->with([
            'units' => function($q) use ($storeID, $request) {
                $q->where('store_id', $storeID)->orWhere('store_id', '=',null)->orderBy('order')->active()->valid()->get();
                return $q;
            },
            'images' => function($q) use ($locale) {
                return $q->where('locale', '=', $locale);
            },
            'units.unitable',
            'units.unitable.images' => function ($q) use ($locale) {
                return $q->where('locale', '=', $locale);
            },
        ]);

        // - Force Update Banner
        if (!empty($request->headers) && !empty($request->header('X-VERSION')) && $request->header('X-VERSION') < 20000) {
            $componentsQuery->whereIn('id', $forceBannerID);
        } else {
            $componentsQuery->whereNotIn('id', $forceBannerID);
        }

        // - App Update Banner
        if (!empty($request->headers) && !empty($request->header('X-VERSION')) &&
            $request->header('X-VERSION') < 20000 || $request->header('X-VERSION') > 20003) {
                $componentsQuery->where('id', '!=', $appUpdateBannerID);
        }

        // - 1k mall banner
        // if (!empty($request->headers) &&
        //     !empty($request->header('X-VERSION')) &&
        //     $request->header('X-VERSION') < 21000) {
        //         $componentsQuery->where('id', '!=', $Mall1KBannerID);
        // }

        // - Referral banner
        // if (!empty($request->headers) &&
        //     !empty($request->header('X-VERSION')) &&
        //     $request->header('X-VERSION') < 21100) {
        //         $componentsQuery->where('id', '!=', $referralBannerID);
        // }

        // - WhatsApp Banner
        // if (!empty($request->headers) && !empty($request->header('X-VERSION')) && ($request->header('X-VERSION') >= 14107) && ($request->header('X-SOURCE') == 'android_app')) {
        //     // $components = Cache::remember($cacheKey, $cacheTime, function () use($page, $locale, $storeID, $bannerID) {
        //         if ($page === 'home') {
        //             $componentsQuery = $componentsQuery->orWhere('id', $WhatsAppBannerID);
        //         } else if ($page === "offers") {
        //             $componentsQuery = $componentsQuery->where('id', '!=', $WhatsAppBannerID);
        //         }
        //     // });
        // }

        $components = $componentsQuery->orderBy('order')->paginate(config('consumer.AppComponentsCountInHome'));
        return $components;
    }

    public function orderUpdate(array $orders) {
        foreach($orders as $order => $component_id) {
            DB::table('app_components')->where('id', $component_id)->update(['order' => $order+1]);
        }
    }

    public function suggestProducts(string $term): array {
        $term = preg_replace('/(\+|-|&&|\|\||!|\(|\)|\{|}|\[|]|\^|"|~|\*|\?|:|\/|\\\)/', '\\\$1', $term);
        return DB::table('products')->select(DB::raw('id, name as text'))->where('name', 'LIKE', "%{$term}%")->limit(20)->get()->toArray();
    }

    // private function topSelling($component,$store_id) {
    //     $cacheKey = 'app_top_selling_home_'.$store_id;
    //     $cacheTime = 300; //In Seconds
    //     $products = Cache::remember($cacheKey, $cacheTime, function () use($component,$store_id) {
    //                     return DB::select(
    //                             "
    //                             SELECT products.id, COALESCE(sum(order_items.quantity),0) orders FROM products
    //                             LEFT JOIN product_store ON product_store.product_id=products.id
    //                             LEFT JOIN order_items ON order_items.product_id=product_store.product_id
    //                             WHERE product_store.store_id = $store_id
    //                             AND order_items.updated_at >= (CURDATE() - interval 30 day)
    //                             GROUP BY products.id
    //                             ORDER BY orders DESC limit ?", [$component->columns]);
    //                 });
    //     return collect($products)->pluck('id')->toArray();
    // }
    //
    // private function heavyDiscounts($component, $store_id) {
    //     $cacheKey = 'app_discounts_home_'.$store_id;
    //     $cacheTime = 300; //In Seconds
    //     $products = Cache::remember($cacheKey, $cacheTime, function () use($component,$store_id) {
    //                     return DB::select("
    //                             SELECT p.id AS id, p.name, p.mrp, p.price, 1-p.price/p.mrp AS discount,
    //                             SUM(IF(i.status = 0 OR i.quantity = 0 OR i.id IS NULL,0,i.quantity)) AS stock
    //                             FROM products p
    //                             LEFT JOIN product_vendor pvd ON pvd.product_id = p.id
    //                             LEFT JOIN niyoweb.products np ON np.id = pvd.vendor_product_identifier
    //                             LEFT JOIN niyoweb.groups_products gp ON gp.product_id = np.id
    //                             LEFT JOIN niyoweb.wh_group_abc wga ON wga.group_id = gp.group_id
    //                             LEFT JOIN inventories i ON i.product_id = p.id
    //                             WHERE 1-p.price/p.mrp > 0.07 AND np.status=1
    //                             AND wga.class_abc = 'A'
    //                             GROUP BY p.id
    //                             HAVING SUM(IF(i.status = 0 OR i.quantity = 0 OR i.id IS NULL,0,i.quantity)) > 0
    //                             ORDER BY 1-p.price/p.mrp DESC limit $component->columns");
    //                   });
    //     return collect($products)->pluck('id')->toArray();
    // }

    private function productUnits(&$component, $products) {
        foreach ($products as $k => $product) {
            $unit = new AppComponentUnit();
            $unit->component_id = $component->id;
            $unit->unitable_type = 'App\\Models\\Product';
            $unit->unitable_id = $product;
            $unit->type = 'product';
            $unit->order = $k+1;
            $unit->active = 1;
            $unit->deeplink = "niyotail://consumer/appLink/productDetails/$product";
            $component->units[] = $unit;
        }
        return $component;
    }
}
