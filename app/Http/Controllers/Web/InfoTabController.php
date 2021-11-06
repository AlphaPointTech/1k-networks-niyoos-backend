<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Store;
use App\Services\InfoTabService;
use App\Http\Requests\Web\InfoTab\CreateRequest as InfoTabCreateRequest;

class InfoTabController extends Controller
{
    public function index(InfoTabService $service)
    {
       $images = $service->get();
       $stores = Store::where('status', 1)->get();
       $image_status = [0, 1];
       return view('web.info_tab.index')->with(compact('images', 'image_status', 'stores'));
    }

    public function create (InfoTabCreateRequest $request, InfoTabService $service)
    {
        $service->create($request);
        return redirect()->back()->with('success', 'Image uploaded successfully!');
    }
       
    public function update ($id, Request $request, InfoTabService $service)
    {
        $service->update($request, $id);
        return redirect()->back()->with('success', 'Image updated successfully!');
    }

    public function delete ($id, InfoTabService $service)
    {
        $service->delete($id);
        return redirect()->back()->with('success', 'Image deleted successfully!');
    }
}
