<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\AppComponentUnitService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class AppComponentUnitController extends Controller
{
    public function store(Request $request, AppComponentUnitService $service)
    {
        $service->create($request);
        return Redirect::back()->with('message', 'success');
    }

    public function update(Request $request, $id, AppComponentUnitService $service)
    {
        $service->update($request, $id);
        return Redirect::back()->with('message', 'success');
    }

    public function destroy($id, AppComponentUnitService $service)
    {
        $service->delete($id);
        return response()->json(['success' => true]);
    }

    public function OrderUpdate(Request $request, AppComponentUnitService $service)
    {
        abort_if((empty($request->json('orders'))), 400, 'invalid request');
        $service->orderUpdate($request->json('orders'));
        return response()->json(['success' => true]);
    }
}
