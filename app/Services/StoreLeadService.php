<?php

namespace App\Services;

use App\Http\Requests\Request;
use App\Jobs\SendStoreLeadMail;
use App\Models\Customer;
use App\Models\StoreLead;

class StoreLeadService extends Service
{
    private function processData(Request $request, StoreLead $storeLead)
    {
        $storeLead->name = $request->name;
        $storeLead->mobile = $request->mobile;
        $storeLead->location = $request->location;
        $storeLead->existing_store = ($request->existing_store == 'true') ? 1 : 0;
        if ($request->existing_store == 'true') {
            $storeLead->store_name = $request->store_name;
            $storeLead->store_size = $request->store_size;
            $storeLead->store_address = $request->store_address;
        } else {
            $storeLead->home_address = $request->home_address;
        }
        return $storeLead;
    }

    public function generateLead(Request $request, Customer $customer)
    {
        $storeLead = new StoreLead();
        $storeLead = $this->processData($request, $storeLead);
        $storeLead->save();
        dispatch(new SendStoreLeadMail($storeLead, $customer, $request->header('X-VERSION')));
    }
}
