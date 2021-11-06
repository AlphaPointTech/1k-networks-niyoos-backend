<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AppImage;
use App\Services\AppImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class AppImageController extends Controller
{
    public function store(Request $request)
    {
        $service = new AppImageService();
        $service->create($request);
        return Redirect::back()->with('message', 'success');
    }

    public function update(Request $request, $id)
    {
        $service = new AppImageService();
        $service->update($request, $id);
        return Redirect::back()->with('message', 'success');
    }
    
    public function destroy($id)
    {
        $service = new AppImageService();
        $service->delete($id);
        return response()->json(['success' => true]);
    }
}
