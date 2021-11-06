<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Grids\CustomerGrid;
use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Grids\CustomerOrderGrid;
use App\Grids\CustomerPointsGrid;
use App\Services\CustomerService;

use App\Http\Requests\Api\Customer\V1\CustomerRequest;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $grid = CustomerGrid::get();
        if ($request->ajax()) {
            return $grid;
        }

        return view('web.customer.index', [
            'grid' => $grid
        ]);
    }

    public function profile($id)
    {
        $customer = Customer::with([
            "orders" => function ($query) {
                $query->orderBy('created_at', 'desc');
                $query->limit(5);
            },
            "pointsDetail",
            "points" => function ($query) {
                $query->orderBy('created_at', 'desc');
                $query->limit(5);
            }
        ])->findOrFail($id);
        return view('web.customer.profile', compact('customer'));
    }

    public function orders($id)
    {
        $grid = CustomerOrderGrid::get(['customer_id' => $id]);
        return view('web.customer.orders', [
            'grid' => $grid
        ]);
    }

    public function points($id)
    {
        $grid = CustomerPointsGrid::get(['customer_id' => $id]);
        return view('web.customer.points', [
            'grid' => $grid
        ]);
    }

    public function update (CustomerRequest $request, $id, CustomerService $customerService)
    {
        $customer = Customer::find($id);
        abort_if(empty($customer), 404);
        return $customerService->update($request, $customer);
    }

    public function status (Request $request, $id, CustomerService $customerService)
    {
        return $customerService->toggleStatus($id, $request);
    }
}
