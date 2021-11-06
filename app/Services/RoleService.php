<?php

namespace App\Services;

use App\Exceptions\ServiceException;
use App\Models\Role;
use Illuminate\Http\Request;

class RoleService extends Service
{
    public function create(Request $request)
    {
        $role=$this->processData($request->name,new Role());
        return $role->save();
    }

    public function update(Request $request)
    {
        $role=Role::find($request->id);
        if(empty($role)) {
            throw new ServiceException("Role doesn't exist!");
        }
        $this->checkForDuplicate($request->name,$request->id);
        $role=$this->processData($request->name,$role);
        $permissions=$request->has('permissions')?$request->permissions:[];
        $role->permissions()->sync($permissions);
        return $role->save();
    }

    public function delete(Request $request)
    {
        $role=Role::find($request->id);
        if(empty($role)) {
            return $this->setErrorAndReturn("Role doesn't exist!");
        }
        return $role->delete();
    }
    private function processData($name, Role $role)
    {
        $role->name = $name;
        return $role;
    }

    private function checkForDuplicate($name, $id = null)
    {
        $roleQuery = Role::where('name', $name);
        if (!empty($id)) {
            $roleQuery->where('id', '!=', $id);
        }
        $role = $roleQuery->first();
        if (!empty($role)) {
            throw new ServiceException('Name already taken.');
        }
    }
}
