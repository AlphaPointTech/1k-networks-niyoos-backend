<?php

namespace App\Services;

use App\Models\AppComponent\AppObject;
use App\Services\Service;

class AppObjectService extends Service
{
    public function create($request) {
        AppObject::create([
            'name' => $request->name,
            'type' => $request->type,
            'store_id' => null,
            'active' => empty($request->active) ? 0 : $request->active,
        ]);
    }

    public function update($request, $id) {
        AppObject::where('id', $id)->update([
            'name' => $request->name,
            'type' => $request->type,
            'store_id' => null,
            'active' => empty($request->active) ? 0 : $request->active,
        ]);
    }

    public function delete($id) {
        AppObject::find($id)->delete();
    }

}
