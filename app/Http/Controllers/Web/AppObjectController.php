<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\AppComponent\ComponentRequest;
use App\Models\AppComponent\AppObject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Grids\AppObjectGrid;
use App\Services\AppObjectService;

class AppObjectController extends Controller
{
    private $auth;

    public function __construct()
    {
        $this->auth = Auth::guard('web');
    }

    public function index(Request $request)
    {   
        $grid = AppObjectGrid::get();
         
        if ($request->ajax()) {
            return $grid;
        }
        
        return view('web.objects.index', [
            'grid' => $grid
        ]);
    }

    public function create()
    {
        $types = array('category', 'banner');
        return view('web.objects.form', compact('types'));
    }

    public function store(Request $request, AppObjectService $service)
    {
        $object = $service->update($request);
        $object['message'] = "App Object Created!";
        return response()->json($object);
    }

    public function edit($id)
    {
        $types = array('category', 'banner');
        $object = AppObject::find($id);
        abort_if(empty($object), 404);

        return view('web.objects.form', [
            'object' => $object,
            'types' => $types
        ]);
    }

    public function update(ComponentRequest $request, AppObjectService $service)
    {
        $object = $service->update($request);
            
        $object['message'] = "App Object Updated!";
        return response()->json($object);
    }

    public function destroy($id)
    {
        $service = new AppObjectService();
        $service->delete($id);
        return response()->json(['success' => true]);
    }
}
