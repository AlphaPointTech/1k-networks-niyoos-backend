<?php

namespace App\Services;

use App\Models\AppComponent\AppComponentUnit;
use App\Models\AppComponent\AppObject;
use App\Services\Service;
use Illuminate\Support\Facades\DB;

class AppComponentUnitService extends Service
{
    public function create($request) {
        if($request->type === 'object') {
            $object = AppObject::create([
                'name' => $request->name,
                'type' => $request->type,
                'active' => 1,
            ]);
            $request->merge(['unitable_type' => AppObject::class, 'unitable_id' => $object->id]);
        }

        // Todo: create a service to generate deeplinks based on type/id
        if($request->type === 'product') {
            $deeplink = "niyotail://consumer/appLink/productDetails/$request->unitable_id";
            $request->merge(['deeplink' => $deeplink]);
        }
        elseif(in_array($request->type, ['brand', 'category'])) {
            $deeplink = "niyotail://consumer/appLink/productList/$request->type/$request->unitable_id";
            $request->merge(['deeplink' => $deeplink]);
        }

        AppComponentUnit::create([
            'component_id' => $request->component_id,
            'unitable_type' => $request->unitable_type,
            'unitable_id' => $request->unitable_id,
            'type' => $request->type ?? AppComponentUnit::TYPE_OBJECT,
            'order' => AppComponentUnit::latest()->first()->id,
            'store_id' => $request->store_id ?? null,
            'active' => empty($request->active) ? 0 : $request->active,
            'deeplink' => $request->deeplink,
            'valid_from' => $request->valid_from,
            'valid_to' => $request->valid_to,
            'ratio_x' => $request->ratio_x,
            'ratio_y' => $request->ratio_y,
            'width' => $request->width,
        ]);
    }

    public function update($request, $id) {
        $unit = AppComponentUnit::where('id', $id)->with('unitable', 'images')->first();
        $unit->unitable->update([
            'name' => $request->name,
        ]);

        $unit->update([
            'component_id' => (int)$request->component_id,
            'unitable_type' => $request->unitable_type,
            'unitable_id' => (int)$request->unitable_id,
            // 'type' => $request->type,
            'order' => (int)$unit->order ?? AppComponentUnit::latest()->first()->id,
            'store_id' => $request->store_id ?? null,
            'active' => empty($request->active) ? 0 : (int)$request->active,
            'deeplink' => $request->deeplink,
            'valid_from' =>  $request->valid_from,
            'valid_to' =>  $request->valid_to,
            'ratio_x' => $request->ratio_x,
            'ratio_y' => $request->ratio_y,
            'width' => $request->width
        ]);
    }

    public function delete($id) {
        $unit = AppComponentUnit::where('id', $id)->with('unitable', 'images')->first();

        if ($unit->type === "object") {
            $unit->images()->delete();
            $unit->unitable()->delete();
        }

        $unit->delete();
    }

    public function orderUpdate(array $orders) {
        foreach($orders as $order => $unit_id) {
            DB::table('app_component_units')->where('id', $unit_id)->update(['order' => $order+1]);
        }
    }
}
