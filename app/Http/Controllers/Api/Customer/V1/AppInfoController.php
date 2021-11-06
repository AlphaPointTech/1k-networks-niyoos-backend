<?php

namespace App\Http\Controllers\Api\Customer\V1;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Models\City;
use App\Http\Resources\Api\Customer\V1\CityResource;

class AppInfoController extends Controller
{
    public function index(Request $request)
    {
        $data = [];
        $data['version'] = config('consumer.APP_VERSION');
        $data['force'] = (bool) config('consumer.FORCE_VERSION');
        $data['age_group'] = config('consumer.AGE_GROUPS');
  		$data['cities'] = CityResource::collection(City::get());

        return response()->json(['data' => $data]);
    }

    public function howitworks (Request $request)
    {
        return view('web.webview.1kmall-works');
    }
}
