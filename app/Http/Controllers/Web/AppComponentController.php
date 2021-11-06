<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AppComponent\AppComponent;
use App\Models\AppComponent\AppComponentUnit;
use App\Models\AppImage;
use App\Models\Store;
use App\Services\AppComponentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class AppComponentController extends Controller
{
    private $auth;

    public function __construct()
    {
        $this->auth = Auth::guard('web');
    }

    public function index(Request $request)
    {
        $components = AppComponent::with([
            'units' => function ($q) {
                return $q->orderBy('order');
            }, 'units.unitable.images', 'images', 'store', 'units.store'
        ])->orderBy('order')->get();

        $stores = Store::all();

        return response()->view('web.app_component.index', [
            'components' => $components,
            'unit_types' => array_values(AppComponentUnit::getConstants('TYPE')),
            'types' => array_values(AppComponent::getConstants('TYPE')),
            'pages' => array_values(AppComponent::getConstants('PAGE')),
            'activePage' => 'all',
            'image_types' => array_values(AppImage::getConstants('TYPE')),
            'locales' => ['hi', 'en'],
            'stores' => $stores
        ]);
    }

    public function store(Request $request, AppComponentService $service)
    {
        $service->create($request);
        return Redirect::to('/app-components')->with('message', 'success');
    }

    public function update(Request $request, $id, AppComponentService $service)
    {
        $service->update($request, $id);
        return Redirect::to('/app-components')->with('message', 'success');
    }

    public function show()
    {
        return Redirect::to('/app-components');
    }

    public function destroy($id, AppComponentService $service)
    {
        $service->delete($id);
        return response()->json(['success' => true]);
    }

    public function SuggestProducts(Request $request, AppComponentService $service)
    {
        abort_if(empty($request->term), 400, 'term missing');
        $products = $service->suggestProducts($request->term);
        return response()->json(['results' => $products]);
    }

    public function OrderUpdate(Request $request, AppComponentService $service)
    {
        abort_if((empty($request->json('orders'))), 400, 'orders missing');
        $service->orderUpdate($request->json('orders'));
        return response()->json(['success' => true]);
    }
}
