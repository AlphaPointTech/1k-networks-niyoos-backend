<?php

namespace App\Http\Controllers\Api\Website\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\AppComponentService;
use App\Models\AppComponent\AppComponent;
use App\Http\Resources\Api\Website\V1\AppComponentResource;

class AppComponentController extends Controller
{
    public function index($page, Request $request, AppComponentService $service)
    {
        abort_if(!in_array($page, array_keys(AppComponent::getConstants('page'))), 422, 'Page invalid');
        return AppComponentResource::collection($service->getComponents($page, $request));
    }
}
