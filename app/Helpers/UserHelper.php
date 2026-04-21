<?php

use App\Models\Role;
use App\Models\User;

if (!function_exists('is_admin')) {

    function is_admin(): bool
    {
       
        $user = auth()->user();

        $adminRoleId = Role::where('name', 'Administrador')->value('id');

        return $user->role_id === $adminRoleId;
    }
}