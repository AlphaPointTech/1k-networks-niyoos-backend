<?php


namespace App\Http\Controllers\Api\Customer\V1;


use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;

const DISTANCE_LIMIT = 0.05;
class GameController extends Controller
{
    public function storeValidation(Request $request)
    {
        $storeQuery = Store::with('storeParam')->consumer()->withoutTestStores();
        $storeQuery = $storeQuery
            ->orderByDistance($request->latitude, $request->longitude)
            ->having('distance', '<=', 0.05)
            ->get();
        if ($storeQuery->isEmpty())
            return response()->json(["success" => false]);
        return response()->json(["success" => true]);
    }
}
