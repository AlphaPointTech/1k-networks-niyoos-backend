<?php

namespace App\Services;

use App\Models\Chain;
use App\Services\Service;
use App\Exceptions\ServiceException;
use Illuminate\Http\Request;

class ChainService extends Service
{
    private function processData(Request $request, Chain $chain)
    {
        $chain->company_name = $request->company_name;
        $chain->address = $request->address;
        $chain->city = $request->city;
        $chain->pincode = $request->pincode;
        $chain->state = $request->state;
        $chain->country_id = $request->country_id ?? 101;
        $chain->tin = $request->tin;
        $chain->cin = $request->cin;
        $chain->gstin = $request->gstin;

        return $chain;
    }

    public function update(Request $request)
    {
        $chain = Chain::find($request->chain_id);
        if (empty($chain)) {
            throw ServiceException("Chain Not Found");
        }

        $chain = $this->processData($request, $chain);
        $chain->save();
    }
}
