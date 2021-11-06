<?php

namespace App\Services;

use App\Services\Service;
use App\Exceptions\ServiceException;
use App\Models\CustomerAddress;
use Illuminate\Http\Request;

class CustomerAddressService extends Service
{
    public function create(Request $request, $customerId): CustomerAddress
    {
        $address = new CustomerAddress();
        $address->customer_id = $customerId;
        $address = $this->processAddressData($request, $address);
        $address->save();
        return $address;
    }

    public function update(Request $request, CustomerAddress $customerAddress): CustomerAddress
    {
        $address = $this->processAddressData($request, $customerAddress);
        $address->save();
        return $address;
    }

    private function processAddressData(Request $request, CustomerAddress $address)
    {
            $address->title = $request->title;
            $address->address = $request->address;
            $address->landmark = $request->landmark;
            $address->pincode = $request->pincode;
            $address->city_id = $request->city_id;
            $address->latitude = $request->latitude;
            $address->longitude = $request->longitude;
            return $address;
    }

    public function delete($id)
    {
        $address = CustomerAddress::where(['id' => $id,'status' => 1])->first();
        if(empty($address))
            throw new ServiceException("Address not found!!");

		$address->status = 0;
        $address->save();
        return $address;
    }
}
