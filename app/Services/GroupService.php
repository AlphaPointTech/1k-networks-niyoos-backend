<?php

namespace App\Services;

use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
/**
 * Class BrandService
 *
 * @package Niyotail\Services
 *
 */
class GroupService extends Service
{
    public function create(Request $request)
    {
        $group = new Group();
        $group = DB::transaction(function () use ($group, $request) {
            $group->id = $request->id;
            $group->name = $request->name;
            $group->brand_id = $request->brand_id;
            $group->save();
            return $group;
        });
        return $group;
    }

    public function update(Request $request)
    {
        $group = Group::find($request->id);
        if (empty($group)) {
            throw new ServiceException('Invalid Group');
        }
        $group->name = $request->name;
        $group->brand_id = $request->brand_id;
        $group->save();
    }

    public function delete($id)
    {
        $group = Group::find($id);
        if (empty($group)) {
            throw new ServiceException('Invalid Group');
        }
        return $group->delete();
    }
}
