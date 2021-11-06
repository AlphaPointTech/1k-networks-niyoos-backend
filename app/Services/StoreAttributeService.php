<?php


namespace App\Services;


use App\Exceptions\ServiceException;
use App\Http\Requests\Request;
use App\Models\StoreAttribute;

class StoreAttributeService extends Service
{
    public function create(Request $request)
    {
        $storeAttribute = $this->processData($request, (new StoreAttribute()));
        $storeAttribute->save();
        return $storeAttribute;
    }

    public function update(Request $request): StoreAttribute
    {
        $storeAttribute = StoreAttribute::find($request->id);
        if(empty($storeAttribute)){
            throw new ServiceException('Invalid Store Attribute');
        }
        $storeAttribute = $this->processData($request,$storeAttribute);
        $storeAttribute->save();
        return $storeAttribute;
    }

    public function toggleStatus(Request $request): StoreAttribute
    {
        $storeAttribute = StoreAttribute::find($request->id);
        if(empty($storeAttribute)){
            throw new ServiceException('Invalid Store Attribute');
        }
        $storeAttribute->status = !$storeAttribute->status;
        $storeAttribute->save();
        return $storeAttribute;
    }

    private function processData(Request $request, StoreAttribute $storeAttribute): StoreAttribute
    {
        $storeAttribute->store_id = $request->store_id;
        $storeAttribute->attribute_id = $request->attribute_id;
        $storeAttribute->value = $request->value;
        $storeAttribute->date_from = $request->date_from;
        $storeAttribute->date_to = $request->date_to;
        return $storeAttribute;
    }
}
