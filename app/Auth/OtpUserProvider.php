<?php

namespace App\Auth;

use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Support\Str;

class OtpUserProvider extends EloquentUserProvider implements UserProvider
{
    public function validateCredentials(AuthenticatableContract $user, array $credentials)
    {
        $otp = $credentials['otp'];
        if (!empty($otp)) {
            if ($user->otp == $otp) {
                if (strtotime('now') > strtotime($user->otp_expiry)) {
                    return false;
                }
                return true;
            }
            return false;
        }
        return false;
    }

    public function retrieveByCredentials(array $credentials)
    {
        if (empty($credentials)) {
            return;
        }

        // First we will add each credential element to the query as a where clause.
        // Then we can execute the query and, if we found a user, return it in a
        // Eloquent User "model" that will be utilized by the Guard instances.
        $query = $this->newModelQuery();

        foreach ($credentials as $key => $value) {
            if (Str::contains($key, 'otp')) {
                continue;
            }

            if (is_array($value) || $value instanceof Arrayable) {
                $query->whereIn($key, $value);
            } else {
                $query->where($key, $value);
            }
        }

        return $query->first();
    }
}
