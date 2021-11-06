<?php

namespace App\Http\Controllers\Web;
use App\Http\Controllers\Controller;
use App\Models\Store;

class SettingController extends Controller
{
    public function changeStore($id)
    {
        $store = Store::findOrFail($id);
        //TODO:: Check if user is allowed to change to particular store
        session(['store_id' => $store->id]);
        return redirect()->back();
    }
}
