<?php

namespace App\Http\Controllers\Api\Customer\V1;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

use App\Services\BannerService;
use App\Models\Banner;

use App\Http\Requests\Api\Customer\V1\BannerRequest;
use App\Http\Resources\Api\Customer\V1\BannerResource;

class BannerController extends Controller
{
    public function index(BannerRequest $request, BannerService $service)
    {
        $banners = $service->getAllBanners();
        return BannerResource::collection($banners);
    }

    public function detail(BannerRequest $request, $id)
    {
        $banner = Banner::find($id);;

        if(empty($banner))
            return response()->json(['message' => 'Banner Not Found.'], 422);

        return new BannerResource($banner);
    }
}
