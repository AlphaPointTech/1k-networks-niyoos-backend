<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Grids\ProductGroupGrid;
use App\Models\Group;

class ProductGroupController extends Controller
{
    public function index(Request $request)
    {
        $grid = ProductGroupGrid::get();

        if ($request->ajax()) {
            return $grid;
        }

        return view('web.product-group.index', [
            'grid' => $grid
        ]);
    }

    public function edit ($id) {
        $group = Group::where('id', $id)->with('products', 'brand')->first();
        abort_if(empty($group), 404);
        return view('web.product-group.form')->with(compact('group'));
    }
}
