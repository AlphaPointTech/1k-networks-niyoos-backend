<?php

namespace App\Http\Controllers\Web;

use App\Grids\PosUserGrid;
use App\Http\Controllers\Controller;
use App\Services\PosUserService;
use Illuminate\Http\Request;
use App\Models\PosUser;
use App\Http\Requests\Web\PosUser as PosUserRequest;

class PosUserController extends Controller
{
    public function index(Request $request)
    {
        $grid = PosUserGrid::get();
        if ($request->ajax()) {
            return $grid;
        }
        return view('web.pos_user.index', [
            'grid' => $grid
        ]);
    }

    public function create()
    {
        return view('web.pos_user.form');
    }

    public function edit($id)
    {
        $posUser = PosUser::with('store')->find($id);
        abort_if(empty($posUser), 404);
        return view('web.pos_user.form', [
            'posUser' => $posUser,
        ]);
    }

    public function store(PosUserRequest\StoreRequest $request, PosUserService $posUserService)
    {
        $posUser = $posUserService->create($request);
        $posUser['message'] = "PoS User Created!";
        return response()->json($posUser);
    }

    public function update(PosUserRequest\UpdateRequest $request, PosUserService $posUserService)
    {
        $posUser = $posUserService->update($request);
        $posUser['message'] = "PoS User Updated!";
        return response()->json($posUser);
    }
}
