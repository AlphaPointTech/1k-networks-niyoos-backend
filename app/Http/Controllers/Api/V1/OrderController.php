<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Api\V1\Order\CreateRequest;
use Carbon\Carbon;
use App\Models\Order;
use App\Models\SyncError;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Api\V1\Order\BulkCreateRequest;
use App\Http\Resources\Api\V1\Order\OrderResource;
use App\Models\Store;
use App\Services\FluidOrder\OrderService;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    //TODO:: send on updated_at basis timestamp
    public function index(Request $request)
    {
        $perPage = $request->per_page ?? 50;
        $timestamp = $request->timestamp;
        // for every login bring max upto 90 days data in local
        $start = Carbon::now()->startOfMonth()->subMonth()->toDateString();

        $orderQuery = Order::with('items.discounts', 'payments', 'items.taxes', 'items.product', 'items.parentItem', 'customer', 'shippingAddress.city.state')
            ->where('store_id', $request->store_id)
            ->whereNotIn('status', [Order::STATUS_PENDING_PAYMENT]);

        if (!empty($timestamp)) {
            $orderQuery->where(\DB::raw('UNIX_TIMESTAMP(updated_at)'), '>', $timestamp);
        } else {
            $orderQuery->where('ordered_at', '>=', $start);
        }
        $orders = $orderQuery->orderBy('updated_at', 'asc')->paginate($perPage);

        $lastUpdatedOrder = Order::where('store_id', $request->store_id)
            ->whereNotIn('status', [Order::STATUS_PENDING_PAYMENT])
            ->orderBy('updated_at', 'desc')->first();

        return OrderResource::collection($orders)->additional(['last_updated_at' => strtotime($lastUpdatedOrder->updated_at)]);;
    }

    public function create(Request $request, OrderService $service)
    {
        $store = Store::where('id', $request->store_id)->first();
        $user = Auth::guard('api')->user();
        $orders = $request->orders;
        $syncedOrders = collect([]);
        foreach ($orders as $order) {
            $order['store_id'] = $request->store_id;
            $validator = Validator::make($order, (new CreateRequest())->rules());
            if ($validator->fails()) {
                $errors = implode(' , ', Arr::flatten($validator->errors()->all()));
                $this->addSyncError($order,"Validation Error", $errors);
                continue;
            }

            try {
                $order = $service->upsert($order, $store, $user);
                $syncedOrders->push($order);
            } catch (\Exception $e) {
                $message = $e->getMessage();
                $stackTrace = $e->getTraceAsString();
                $this->addSyncError($order, $message, $stackTrace);
            }
        }

        return OrderResource::collection($syncedOrders);
    }

    private function addSyncError($order, string $message, string $trace = null)
    {
        SyncError::firstOrCreate(
            ['ref_id' => $order['ref_id']],
            [
                'store_id' => $order['store_id'],
                'ref_id' => $order['ref_id'],
                'json' => json_encode($order),
                'error' => $message,
                'trace' => $trace
            ]
        );
    }
}
