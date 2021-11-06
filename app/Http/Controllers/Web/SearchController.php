<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\TaxGroup;
use App\Models\FastTag;
use App\Models\Group;
use App\Models\Rule;
use App\Models\Tag;

class SearchController extends Controller
{
    public function brands(Request $request)
    {
        return Brand::where("name", "like", "%$request->term%")->limit(10)->get();
    }

    public function categories(Request $request)
    {
        return Category::where('name', 'like', "%$request->term%")->limit(10)->get();
    }

    public function products(Request $request)
    {
        $term = $request->term;
        return Product::where(function ($q) use ($term) {
            $q->where("name", "like", "%$term%")
              ->orWhere("id", "like", "%$term%");
        })->limit(10)->get();
    }

    public function groups(Request $request)
    {
        $term = $request->term;
        return Group::where(function ($q) use ($term) {
            $q->where("name", "like", "%$term%")
              ->orWhere("id", "like", "%$term%");
        })->limit(10)->get();
    }

    public function stores(Request $request)
    {
        return Store::where('name', 'like', "%$request->term%")->limit(10)->get();
    }

    public function tags(Request $request)
    {
        return Tag::where('name', 'like', "%$request->term%")->limit(10)->get();
    }

    public function taxes(Request $request)
    {
        return TaxGroup::active()->where('name', 'like', "%$request->term%")->limit(10)->get();
    }

    public function fastTags(Request $request)
    {
        return FastTag::where('name', 'like', "%$request->term%")->limit(10)->get();
    }
        
    public function customers(Request $request)
    {
        return Customer::where('first_name', 'like', "%$request->term%")->orWhere('last_name', 'like', "%$request->term%")->orWhere('mobile', 'like', "%$request->term%")->limit(10)->get();
    }

    public function rules(Request $request)
    {
        return Rule::where('name', 'like', "%$request->term%")->orWhere("id", "like", "%$request->term%")->limit(10)->get();
    }
}
