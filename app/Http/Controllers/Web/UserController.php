<?php

namespace App\Http\Controllers\Web;

use App\Grids\UserGrid;
use App\Http\Controllers\Controller;
use App\Services\UserService;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use App\Http\Requests\Web\User as UserRequest;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $grid = UserGrid::get();
        if ($request->ajax()) {
            return $grid;
        }
        return view('web.user.index', [
            'grid' => $grid
        ]);
    }

    public function create()
    {
        $roles = Role::get();
        return view('web.user.form', compact('roles'));
    }

    public function edit($id)
    {
        $user = User::with('roles','stores')->find($id);
        $roles = Role::get();
        abort_if(empty($user), 404);
        return view('web.user.form', [
            'user' => $user,
            'roles' => $roles
        ]);
    }

    public function store(UserRequest\StoreRequest $request, UserService $userService)
    {
        $user = $userService->create($request);
        $user['message'] = "User Created!";
        return response()->json($user);
    }

    public function update(UserRequest\UpdateRequest $request, UserService $userService)
    {
        $user = $userService->update($request);
        $user['message'] = "User Updated!";
        return response()->json($user);
    }
}
