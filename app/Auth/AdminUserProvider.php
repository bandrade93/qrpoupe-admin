<?php

namespace App\Auth;

use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Support\Arrayable;

class AdminUserProvider extends EloquentUserProvider
{
    public function retrieveByCredentials(array $credentials): ?\Illuminate\Contracts\Auth\Authenticatable
    {
        $user = parent::retrieveByCredentials($credentials);

        if ($user && !$user->is_admin) {
            return null;
        }

        return $user;
    }
}
