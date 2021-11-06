<?php

namespace App\Services;

use App\Exceptions\ServiceException;
use App\Models\Permission;
use Illuminate\Http\Request;


class PermissionService extends Service
{

    public function create(Request $request)
    {
        $this->checkForDuplicate($request);
        $permission=$this->processData($request,new Permission());
        return $permission->save();
    }

    public function update(Request $request)
    {
        $permission=Permission::find($request->id);
        if(empty($permission)) {
            throw new ServiceException("Permission doesn't exist !");
        }
        $this->checkForDuplicate($request,$request->id);
        $permission=$this->processData($request,$permission);
        return $permission->save();
    }

    public function delete(Request $request)
    {
        $permission=Permission::find($request->id);
        if(empty($permission)) {
            return $this->setErrorAndReturn("Permission doesn't exist !");
        }
        return $permission->delete();
    }

    private function processData(Request $request, Permission $permission)
    {
        $permission->name = $request->name;
        $permission->label = $request->label;
        return $permission;
    }

    private function checkForDuplicate($request, $id = null)
    {
        $permissionQuery = Permission::where('name', $request->name);
        if (!empty($id)) {
            $permissionQuery->where('id', '!=', $id);
        }
        $permission = $permissionQuery->first();
        if (!empty($permission)) {
            throw new ServiceException('Name Already Taken');
        }
    }

}
