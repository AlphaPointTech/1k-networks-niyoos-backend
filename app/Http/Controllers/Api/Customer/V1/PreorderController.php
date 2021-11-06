<?php

namespace App\Http\Controllers\Api\Customer\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Customer\V1\Preorder\AddItemRequest;
use App\Http\Requests\Api\Customer\V1\Preorder\UpdateItemRequest;
use App\Http\Requests\Api\Customer\V1\Preorder\ViewRequest;
use App\Http\Requests\Api\Customer\V1\Preorder\ListRequest;
use App\Http\Requests\Api\Customer\V1\SearchRequest;
use App\Http\Resources\Api\Customer\V1\OrderResource;
use App\Http\Resources\Api\Customer\V1\Preorder\PreorderResource;
use App\Http\Resources\Api\Customer\V1\ProductResource;
use App\Models\OrderPayment;
use App\Models\Preorder;
use App\Models\Product;
use App\Models\Tag;
use App\Services\FluidOrder\Dtos\OrderMetaDto;
use App\Services\FluidOrder\Dtos\PaymentsDto;
use App\Services\FluidOrder\OrderService;
use App\Services\PaymentService;
use App\Services\Preorder\PreorderItemService;
use App\Services\Preorder\PreorderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PreorderController extends Controller
{
    public function index(ListRequest $request)
    {
        $pageTitle = "All Products";

        $products = Product::active()
            ->preorderFilter($request->store_id)
            ->with('brand', 'category')
            ->withProductStore($request->store_id)
            ->orderBy('id', 'desc');

        if(($request->has('filters_for') && $request->filters_for === 'category')) {
            $products = $products->where('category_id', $request->filters_for_id);
            $pageTitle = $products->first()->category->name;
        }

        if(($request->has('filters_for') && $request->filters_for === 'tag')) {
            $products = $products->tagFilter($request->filters_for_id);
            $pageTitle = Tag::find($request->filters_for_id)->name;
        }

        $products = $products->paginate(20);

        return ProductResource::collection($products)->additional(['meta' => [
            'page_title' => $pageTitle
            ]]);
    }

    private function fetch(string $storeId, bool $strict = false)
    {
        $customer = Auth::guard('customer')->user();
        $preorder = Preorder::with('items')->where('customer_id', $customer->id)
            ->where('store_id', $storeId)->whereNull('order_id')->first();
        if (empty($preorder) && !$strict) {
            $preorderService = new PreorderService();
            $preorder = $preorderService->fresh($storeId, $customer->id);
        }
        return $preorder;
    }

    public function cart(ViewRequest $request)
    {
        $preorder = $this->fetch($request->store_id, true);
        if (!empty($preorder) && $preorder->items->isNotEmpty()) {
            $preorderService = new PreorderService();
            $preorderService->build($preorder);
            return new PreorderResource($preorder);
        }
        return ['data' => null];
    }

    public function add(AddItemRequest $request)
    {
        //TODO:: check whether product is preorder enabled or not
        $preorder = $this->fetch($request->store_id);
        $itemService = new PreorderItemService();
        $itemService->upsert($preorder, $request->product_id, $request->quantity, true);
        return new PreorderResource($preorder);
    }

    public function update(UpdateItemRequest $request)
    {
        //TODO:: check whether product is preorder enabled or not
        $preorder = $this->fetch($request->store_id);
        $itemService = new PreorderItemService();
        $itemService->upsert($preorder, $request->product_id, $request->quantity, false);
        return $preorder->items->isNotEmpty() ? new PreorderResource($preorder) : ['data' => null];
    }

    public function store(Request $request, OrderService $service, PaymentService $paymentService)
    {
        $customer = Auth::guard('customer')->user();
        $preorder = Preorder::whereNull('order_id')->where('customer_id', $customer->id)
            ->where('store_id', $request->store_id)->first();
        abort_if(empty($preorder), 422, "Cart is empty.");

        //TODO:: to be removed later, hack for older versions of app.
        if(empty($request->payments)) {
            $paymentsDto = new PaymentsDto();
            $paymentsDto->cash = $preorder->total;
            $paymentsDto->points = 0;
            $paymentsDto->online = 0;
        }
        else {
            $paymentsDto = PaymentsDto::fromCustomer($request);
        }

        $orderMetaDto = OrderMetaDto::create($request);
        $order = $service->createPreorder($preorder, $paymentsDto, $orderMetaDto);

        $payment = null;
        $onlinePayment = $order->payments->where('method', OrderPayment::METHOD_ONLINE)->first();
        if (!empty($onlinePayment)) {
            $request->merge(['gateway' => 'razorpay', 'order_id' => $order->id, 'type' => 'order', 'customer_id' => $order->customer_id]);
            $params = $paymentService->init($request)['payment_params'];
            $payment = ['gateway' => 'razorpay', 'params' => $params];
        }

        return ['data' => new OrderResource($order), 'payment' => $payment];

    }

    public function search(SearchRequest $request)
    {
        $products = Product::active()
            ->preorderFilter($request->store_id)
            ->where('name', 'LIKE', '%'.$request->keyword.'%')
            ->with('brand', 'category')
            ->orderBy('id', 'desc')
            ->take(20)
            ->get();

        return ProductResource::collection($products);
    }
}
