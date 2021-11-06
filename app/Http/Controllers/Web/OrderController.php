<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Grids\OrderGrid;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Events\OrderCreated;
use App\Services\Order\OrderService;
use App\Services\FluidOrder\OrderService as NewOrderService;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $storeId = session()->get('store_id');
        $grid = OrderGrid::get(['storeId' => $storeId]);
        if ($request->ajax()) {
            return $grid;
        }

        return view('web.order.index', [
            'grid' => $grid
        ]);
    }

    public function view($id)
    {
        $order = Order::with('payments','items.product.tags','items.parentItem', 'items.discounts.rule', 'items.rule.rule', 'items.taxes','shippingAddress')->findOrFail($id);
        $discountItemsWithRules = $order->items->pluck('discounts')->flatten()->whereNotNull('rule_id')->unique('rule_id');
        $appliedRules = collect();
        foreach($discountItemsWithRules as $rule)
        {
            $appliedRules->push($rule->rule->name);
        }

        return view('web.order.detail', compact('order','appliedRules'));
    }

    public function cancelOrder($id, OrderService $orderService)
    {
        $order = Order::where('id', $id)->with('items','payments')->first();

        abort_if(empty($order), 404);
        $order = $orderService->cancel($order);
        $order['message'] = "Order Cancelled!";
        return response()->json($order);
    }

    public function moveToPending($id)
    {
        $order = Order::where('status', Order::STATUS_HOLD)->findOrFail($id);
        $order->status = Order::STATUS_PENDING;
        $order->save();

        $order->items()->update(['status' => OrderItem::STATUS_PENDING]);

    }
}
