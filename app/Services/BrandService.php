<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cookie;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
/**
 * Class BrandService
 *
 * @package Niyotail\Services
 *
 */
class BrandService extends Service
{
    public function create(Request $request)
    {
        $brand = new Brand();
        $brand = DB::transaction(function () use ($brand, $request) {
            $brand->name = $request->name;
            $brand->parent_id = $request->parent_id;
            $brand->save();
            return $brand;
        });
        return $brand;
    }

    public function update(Request $request)
    {
        $brand = Brand::find($request->id);
        if (empty($brand)) {
            throw new ServiceException('Invalid Brand');
        }
        $brand->name = $request->name;
        $brand->parent_id = $request->parent_id;
        $brand->save();
    }

    public function delete($id)
    {
        $brand = Brand::find($id);
        if (empty($brand)) {
            throw new ServiceException('Invalid Brand');
        }
        return $brand->delete();
    }
}
