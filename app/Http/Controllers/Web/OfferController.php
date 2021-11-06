<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Grids\OfferGrid;
use App\Services\OfferService;

class OfferController extends Controller
{
    private $auth;

    public function __construct()
    {
        $this->auth = Auth::guard('web');
    }

    public function index(Request $request)
    {   
        $grid = OfferGrid::get();
         
        if ($request->ajax()) {
            return $grid;
        }
        
        return view('web.offers.index', [
            'grid' => $grid
        ]);
    }

    public function create()
    {
        $types = array('category', 'banner');
        return view('web.offers.form', compact('types'));
    }

    public function store(Request $request, OfferService $service)
    {
        $offer = $service->update($request);
        $offer['message'] = "Offer Created!";
        return response()->json($offer);
    }

    public function edit($id)
    {
        $types = array('category', 'banner');
        $offer = Offer::find($id);
        abort_if(empty($offer), 404);

        return view('web.objects.form', [
            'offer' => $offer,
            'types' => $types
        ]);
    }

    public function update(Request $request, OfferService $service)
    {
        $offer = $service->update($request); 
        $offer['message'] = "Offer Updated!";
        return response()->json($offer);
    }

    public function destroy($id)
    {
        // return AppComponentUnit::find($id)->delete();
    }
}
