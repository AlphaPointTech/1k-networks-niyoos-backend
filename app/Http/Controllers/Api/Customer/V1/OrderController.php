<?php

namespace App\Http\Controllers\Api\Customer\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Customer\V1\Order\CancelRequest;
use App\Http\Requests\Api\Customer\V1\Order\ViewOrderHistoryRequest;
use App\Http\Resources\Api\Customer\V1\OrderResource;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderPayment;
use App\Models\OrderMeta;
use App\Services\Cart\CartService;
use App\Services\FluidOrder\Dtos\PaymentsDto;
use App\Services\FluidOrder\Dtos\OrderMetaDto;
use App\Services\FluidOrder\OrderService as FluidOrderOrderService;
use App\Services\Order\OrderService;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index(ViewOrderHistoryRequest $request)
    {
        $customer = Auth::guard('customer')->user();

        $activeOrders = Order::customerActiveOrders($customer)->with('store.storeParam', 'items', 'payments')->orderBy('created_at', 'desc')->get();
        $pastOrders = Order::customerPastOrders($customer)->with('store.storeParam', 'items', 'payments')->orderBy('created_at', 'desc')->take(8)->get();

        $response = [];
        $active['title'] = 'active';
        $active['orders'] = OrderResource::collection($activeOrders);

        $completed['title'] = 'completed';
        $completed['orders'] = OrderResource::collection($pastOrders);

        $response['data'] = [$active, $completed];
        return $response;
    }

    public function detail(Request $request, $id)
    {
        $customer = Auth::guard('customer')->user();
        $order = Order::where('customer_id', $customer->id)->with('store', 'items')->where('ref_id', $id)->first();

        if (empty($order))
            return response()->json(['message' => 'Not Found.'], 404);

        return new OrderResource($order);
    }

    public function history(ViewOrderHistoryRequest $request)
    {
        $customer = Auth::guard('customer')->user();
        $orders = Order::where('customer_id', $customer->id)->with('store.storeParam', 'items')->orderBy('created_at', 'desc')->paginate();
        return OrderResource::collection($orders);
    }

    public function cancel(Request $request, OrderService $orderService, $id)
    {
        $customer = Auth::guard('customer')->user();
        $order = Order::where('customer_id', $customer->id)->where('ref_id', $id)->with('items', 'payments')->first();

        if (empty($order))
            return response()->json(['message' => 'Not Found.'], 404);
        $orderService->cancel($order);
        return new OrderResource($order);
    }

    public function store(Request $request, FluidOrderOrderService $orderService, PaymentService $paymentService)
    {
        $customer = Auth::guard('customer')->user();
        $cart = Cart::whereNull('order_id')->where('customer_id', $customer->id)
            ->where('store_id', $request->store_id)->first();
        abort_if(empty($cart), 422, "Cart is empty.");
        $paymentsDto = PaymentsDto::fromCustomer($request);
        $orderMetaDto = OrderMetaDto::create($request);
        $order = $orderService->create($cart, $paymentsDto, $request->hash, $orderMetaDto);

        $payment = null;
        $onlinePayment = $order->payments->where('method', OrderPayment::METHOD_ONLINE)->first();
        if (!empty($onlinePayment)) {
            $request->merge(['gateway' => 'razorpay', 'order_id' => $order->id, 'type' => 'order', 'customer_id' => $order->customer_id]);
            $params = $paymentService->init($request)['payment_params'];
            $payment = ['gateway' => 'razorpay', 'params' => $params];
        }

        return ['data' => new OrderResource($order), 'payment' => $payment];
    }
}
