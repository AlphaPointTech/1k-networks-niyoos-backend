<?php

namespace App\Services;

use App\Exceptions\ServiceException;
use App\Helpers\PaymentGateways\Payment;
use App\Models\Store;
use App\Models\StoreAttribute;
use App\Models\StoreParam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class StoreService extends Service
{
    public function create(Request $request)
    {
        DB::transaction(function() use ($request) {
            $store = new Store();
            $store = $this->processData($request, $store, self::TYPE_CREATE);
            $store->save();
            $this->addOrUpdateStoreAttributes($store, $request);
            $this->updateStoreParams($store, $request);
            if(!$store->canActivate()) {
                $store->status = 0;
                $store->save();
            }
        });
    }


    private function processData(Request $request, Store $store, $type)
    {
        if ($type == self::TYPE_CREATE) {
            $store->chain_id = $request->chain_id;
        }
        $store->name = $request->name;
        $store->address = $request->address;
        $store->city = $request->city;
        $store->pincode = $request->pincode;
        $store->state = $request->state;
        $store->tin = $request->tin;
        $store->cin = $request->cin;
        $store->gstin = $request->gstin;
        $store->status = $request->status;
        $store->latitude = $request->latitude;
        $store->longitude = $request->longitude;
        $store->branding = $request->branding;

        if ($request->email) {
            $store->email = $request->email;
        }

        if ($request->mobile) {
            $store->mobile = $request->mobile;
        }

        return $store;
    }

    public function addOrUpdateStoreAttributes(Store $store, Request $request): Store
    {
        $storeAttributes = collect([]);
        foreach ($request->storeAttributes as $id => $attribute) {
            $storeAttribute = StoreAttribute::firstOrNew(['store_id' => $store->id, 'attribute_id' => $id]);
            $storeAttribute->value = $attribute['value'];
            $storeAttribute->date_from = $attribute['date_from'];
            if($attribute['date_from'] > $attribute['date_to']){
                throw new ServiceException('Date To should be higher than date from');
            }
            $storeAttribute->date_to = $attribute['date_to'];
            $storeAttribute->status = $attribute['status'];
            $storeAttributes->push($storeAttribute);
        }
        $store->group_attributes()->saveMany($storeAttributes);
        return $store;
    }

    public function updateStoreParams($store, Request $request)
    {
        $storeParam = $store->storeParam;

        if (empty($storeParam)) {
            $storeParam = new StoreParam();
            $storeParam->store_id = $request->id ?? $store->id;
        }

        if (isset($request->delivery_enabled)) {
            $storeParam->delivery_enabled = $request->delivery_enabled;
        }

        $storeParam->max_delivery_distance = (isset($request->max_delivery_distance)) ? $request->max_delivery_distance : StoreParam::MAX_DELIVERY_DISTANCE;


        if (!empty($request->generate_qr) && empty($storeParam->payment_qr_code)) {
            $payment = new Payment();
            $response = $payment->driver('razorpay')->getSmartCollectParameters($request->id, ['qr_code']);
            $paymentQRCode = $response['qr_code'];
            $vpa = $response['vpa'];

            $fileName = uniqid() . ".jpeg";
            $filePath = "media/store/" . $store->id . "/" . $fileName;
            $contents = file_get_contents($paymentQRCode);
            Storage::disk('public')->put($filePath, $contents);
            $storeParam->payment_qr_code = $fileName;
            $storeParam->virtual_account = $vpa;
        }

        if (!empty($request->app_enabled)) {
            $storeParam->app_enabled = $request->app_enabled;
        }
        if (!empty($request->delivery_limit)) {
            $storeParam->delivery_limit = $request->delivery_limit;
        }

        $storeParam->save();
        $store->load('storeParam');
        return $store;
    }

    public function update(Request $request)
    {
        $store = Store::with('storeParam')->find($request->id);

        if (empty($store)) {
            throw ServiceException("Store Not Found");
        }

        $store = $this->processData($request, $store, self::TYPE_UPDATE);
        if($store->status == 1 && !$store->canActivate()) {
            throw new ServiceException('Please Fill the required attributes');
        }
        $store->save();
        $this->updateStoreParams($store, $request);

        if ($request->status == 0) {
            $this->deactivatePosUsers($store);
        }
    }

    public function deactivatePosUsers(Store $store)
    {
        $store->posUsers()->update(['status' => 0]);
    }

    public function getVirtualPaymentsForStore($store)
    {
        $payment = new Payment();
        $storeParam = $store->storeParam;
        if (!empty($storeParam->payment_qr_code)) {
            $vpa = $storeParam->virtual_account;
            $payments = $payment->driver('razorpay')->getVirtualPayments($vpa);
            return ['payments' => $payments, 'vpa' => $vpa];
        }
    }
}
