<?php

namespace App\Http\Controllers\Api\Customer\V1;

use App\Helpers\Utils\DistanceUtility;
use App\Models\Store;
use App\Models\StoreParam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Services\CustomerAddressService as AddressService;
use App\Models\CustomerAddress;
use App\Http\Requests\Api\Customer\V1\CustomerAddressRequest;
use App\Http\Resources\Api\Customer\V1\CustomerAddressResource;
use Illuminate\Support\Facades\Log;

class CustomerAddressController extends Controller
{
    private $auth;

    public function __construct()
    {
        $this->auth = Auth::guard('customer');
    }

    public function index(Request $request)
    {
        $customer = $this->auth->user();
        $store = Store::find($request->header('storeid'))->first();
        $storeParam = StoreParam::where('store_id', $request->header('storeid'))->first();
        $addressesQuery = CustomerAddress::with('city')->where(['customer_id' => $customer->id, 'status' => 1]);
        $addresses = $addressesQuery->get();
        foreach ($addresses as $address) {
            $address->is_deliverable = true;
            $distance = DistanceUtility::haversineGreatCircleDistance($address->latitude, $address->longitude, $store->latitude, $store->longitude);
            Log::info('Max delivery distance ' . $storeParam->max_delivery_distance);
            Log::info('Distance from store ' . $distance);
            if ($distance > $store->storeParam->max_delivery_distance)
                $address->is_deliverable = false;
        }
        return CustomerAddressResource::collection($addresses);
    }

    public function store(CustomerAddressRequest $request, AddressService $service)
    {
        $customer = $this->auth->user();
        $address = $service->create($request, $customer->id);
        return new CustomerAddressResource($address);
    }

    public function update($id, CustomerAddressRequest $request, AddressService $service)
    {
        $customer = $this->auth->user();
        $customerAddress = $customer->addresses->where('id', $id)->first();
        abort_if(empty($customerAddress), 401, 'Unauthorized Access');

        $address = $service->update($request, $customerAddress);
        return new CustomerAddressResource($address);
    }

    public function delete($id, AddressService $service)
    {
        $customer = Auth::guard('customer')->user();
        $address = $customer->addresses->where('id', $id)->first();
        abort_if(empty($address), 401, 'Unauthorized Access');

        $service->delete($id);
        $addresses = CustomerAddress::with('city')->where(['customer_id' => $address->customer_id, 'status' => 1])->get();
        return CustomerAddressResource::collection($addresses);
    }
}
