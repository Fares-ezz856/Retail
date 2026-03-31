<?php

namespace App\Policies;

use App\Models\User;

class ToolPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }
    public function update(User $user, $tool){
        return $user->id==$tool->user_id;
    }
    public function delete(User $user, $tool){
        return $user->id==$tool->user_id;
    }
}
