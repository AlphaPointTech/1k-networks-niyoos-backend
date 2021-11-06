<?php


namespace App\Http\Controllers\Api\Customer\V1;


use App\Http\Controllers\Controller;
use App\Models\CustomerApp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerAppController extends Controller
{
    public function store(Request $request){
        $customer = Auth::guard('customer')->user();
        $customerApp = new CustomerApp();
        $customerApp->customer_id = $customer->id;
        $customerApp->apps = json_decode($request->apps, true);
        $customerApp->save();
        return response()->json(['success' =>  true]);
    }
}
