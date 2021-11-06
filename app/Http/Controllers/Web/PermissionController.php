<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\PermissionService;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    public function store(Request $request,PermissionService $permissionService)
    {
        $permission = $permissionService->create($request);
        return response()->json($permission);
    }

    public function update(Request $request,PermissionService $permissionService)
    {
        $permission = $permissionService->update($request);
        return response()->json($permission);
    }

    public function delete(Request $request,PermissionService $permissionService)
    {
        $permission = $permissionService->delete($request);
        return response()->json($permission);
    }
}
