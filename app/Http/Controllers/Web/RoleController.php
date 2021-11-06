<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\RoleService;
use Illuminate\Http\Request;
use App\Http\Requests\Web\Roles;
use App\Grids\RoleGrid;
use App\Models\Role;
use App\Models\Permission;

class RoleController extends Controller
{

    public function index(Roles\ViewRequest $request)
    {
        $grid = RoleGrid::get();
        if ($request->ajax()) {
            return $grid;
        }
        return view('web.roles.index', [
            'grid' => $grid
        ]);
    }

    public function create(Request $request)
    {
        $roles = Role::get();
        return view('web.roles.form', compact('roles'));
    }

    public function edit($id)
    {
        $role = Role::with('permissions')->find($id);
        abort_if(empty($role), 404);
        $permissions = Permission::orderBy('type', 'asc')->get();
        return view('web.roles.form', [
            'role' => $role,
            'permissions' => $permissions
        ]);
    }

    public function store(Request $request, RoleService $roleService)
    {
        $role = $roleService->create($request);
        return response()->json($role);
    }

    public function update(Request $request, RoleService $roleService)
    {
        $role = $roleService->update($request);
        return response()->json($role);
    }

    public function delete(Request $request, RoleService $roleService)
    {
        $role = $roleService->delete($request);
        return response()->json($role);
    }
}
