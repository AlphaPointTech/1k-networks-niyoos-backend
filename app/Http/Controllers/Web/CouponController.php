<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Grids\CouponGrid;
use App\Services\CouponService;

class CouponController extends Controller
{
    private $auth;

    public function __construct()
    {
        $this->auth = Auth::guard('web');
    }

    public function index(Request $request)
    {
        $grid = CouponGrid::get();

        if ($request->ajax()) {
            return $grid;
        }

        return view('web.coupons.index', [
            'grid' => $grid
        ]);
    }

    public function create()
    {
        return view('web.coupons.form');
    }

    public function store(Request $request, CouponService $service)
    {
        $coupon = $service->store($request);
        $coupon['message'] = "Coupon Created!";
        return response()->json($coupon);
    }

    public function edit($id)
    {
        $coupon = Coupon::find($id);
        abort_if(empty($coupon), 404);

        return view('web.coupons.form', [
            'coupon' => $coupon,
        ]);
    }

    public function update(Request $request, CouponService $service)
    {
        $coupon = $service->update($request);
        $coupon['message'] = "Coupon Updated!";
        return response()->json($coupon);
    }

    public function toggleVisibility($id, Request $request) {
        $coupon = Coupon::findOrFail($id);
        $coupon->is_visible = $request->visibility;
        $coupon->update();
        return $coupon;
    }
    public function destroy($id)
    {
        // return AppComponentUnit::find($id)->delete();
    }
}
