<?php

namespace App\Services;

use App\Exceptions\ServiceException;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserService extends Service
{
    public function create(Request $request)
    {
        $this->checkForDuplicate($request);
        $user = DB::transaction(function() use($request){
            $user = $this->processData($request, new User());
            $user->save();

            $roles = $request->has('roles') ? $request->roles : [];
            $user->roles()->sync($roles);

            $stores = $request->has('stores') ? $request->stores : [];
            $user->stores()->sync($stores);
            return $user;
        });

        return $user;
    }

    public function update(Request $request)
    {
        $user = User::find($request->id);
        if (empty($user))
            throw new ServiceException("User doesn't exist !");
        $this->checkForDuplicate($request, $request->id);
        $user = DB::transaction(function() use($request, $user){
            $user = $this->processData($request, $user, self::TYPE_UPDATE);
            $user->save();

            $roles = $request->has('roles') ? $request->roles : [];
            $user->roles()->sync($roles);

            $stores = $request->has('stores') ? $request->stores : [];
            $user->stores()->sync($stores);
            return $user;
        });
        return $user;
    }

    private function processData(Request $request, User $user, $type = self::TYPE_CREATE)
    {
        if($type == self::TYPE_CREATE) {
            $user->chain_id = $request->chain_id;
        }
        if($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }
        $user->name = $request->name;
        $user->email = $request->email;
        $user->status = $request->status;
        return $user;
    }

    private function checkForDuplicate($request, $id = null)
    {
        $query = User::where('email', $request->email);
        if (!empty($id)) {
            $query->where('id', '!=', $id);
        }
        $user = $query->first();
        if (!empty($user)) {
            throw new ServiceException("User with same email already exist !!");
        }
    }
}
