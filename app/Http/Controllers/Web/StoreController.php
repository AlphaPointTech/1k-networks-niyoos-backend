<?php

namespace App\Http\Controllers\Web;

use App\Exceptions\ServiceException;
use App\Grids\StoreGrid;
use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Store\StoreRequest;
use App\Http\Requests\Web\Store\UpdateAttributesRequest;
use App\Http\Requests\Web\Store\UpdateRequest;
use App\Models\Attribute;
use App\Models\Store;
use App\Services\StoreService;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function index(Request $request)
    {
        $grid = StoreGrid::get();
        if ($request->ajax()) {
            return $grid;
        }

        return view('web.store.index', [
            'grid' => $grid
        ]);
    }

    public function create(Request $request)
    {
        $groupedAttributes = Attribute::with('attributeGroup')->active()->get()->groupBy('attributeGroup.name');
        return view('web.store.form', compact('groupedAttributes'));
    }

    public function edit($id, Request $request)
    {
        /* @var Store $store */
        $store = Store::with('group_attributes')->findOrFail($id);
        $groupedAttributes = Attribute::with('attributeGroup')->active()->get()->groupBy('attributeGroup.name');
        return view('web.store.form', compact('store', 'groupedAttributes'));
    }

    public function store(StoreRequest $request, StoreService $service)
    {
        $store = $service->create($request);
        $store['message'] = "Store Created!";
        return response()->json($store);
    }

    public function update(UpdateRequest $request, StoreService $service)
    {
        try {
            $store = $service->update($request);
        } catch (ServiceException $exception) {
            return response()->json(['message' => $exception->getMessage()], 400);
        }
        $store['message'] = "Store Update!";
        return response()->json($store);
    }

    public function getPaymentQRCode(Request $request, StoreService $service)
    {
        $store = Store::with('storeParam')->findOrFail($request->id);

        $qrCode = !empty($store->storeParam) ? $store->storeParam->payment_qr_code : null;
        if (empty($qrCode)) {
            $request->merge(['generate_qr' => 1]);
            $store = $service->updateStoreParams($store, $request);
            $qrCode = $store->storeParam->payment_qr_code;
        }
        return response()->file($store->payment_qr);
        // return response()->download($store->payment_qr);
    }

    public function updateStoreAttributes(UpdateAttributesRequest $request, StoreService $service)
    {
        $store = Store::find($request->store_id);
        $store = $service->addOrUpdateStoreAttributes($store, $request);
        $store['message'] = "Store Attributes Update!";
        return response()->json($store);
    }
}
