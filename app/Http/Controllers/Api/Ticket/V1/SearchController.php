<?php

namespace App\Http\Controllers\Api\Ticket\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\Ticket\V1\CustomerResource;
use App\Http\Resources\Api\Ticket\V1\StoreResource;
use App\Http\Resources\Api\Ticket\V1\SupportMessageResource;
use App\Http\Resources\Api\Ticket\V1\UserResource;
use App\Models\Customer;
use App\Models\Store;
use App\Models\SupportMessage;
use App\Models\User;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function customers(Request $request)
    {
        $customers = Customer::whereRaw("concat(first_name, ' ', last_name) like '%$request->term%' ")->limit(10)->get();
        return CustomerResource::collection($customers);
    }

    public function users(Request $request)
    {
        $users = User::where('name', 'like', "%$request->term%")->limit(10)->get();
        return UserResource::collection($users);
    }

    public function stores(Request $request)
    {
        $stores = Store::where('name', 'like', "%$request->term%")->limit(10)->get();
        return StoreResource::collection($stores);
    }

    public function tickets(Request $request)
    {
        $tickets = SupportMessage::where('title', 'like', "%$request->term%")->limit(10)->get();
        return SupportMessageResource::collection($tickets);
    }

}
