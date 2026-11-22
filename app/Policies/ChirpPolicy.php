<?php

namespace App\Policies;

use App\Models\Chirp;
use App\Models\User;

class ChirpPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Chirp $chirp): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    
    //Determine whether the user is authorised to update the model.
    //parameters - $user is the currently authenticated user, $chirp is the chirp the user wants to update.
    public function update(User $user, Chirp $chirp): bool
    {
        //the current user (eg id 1) uses a method is() to compare the id to that of the chirp (eg chirp 1).
        return $user->is($chirp->user);
    }

    
    //Determine whether the user is authorised to delete the model.
    //parameters - $user is the currently authenticated user, $chirp is the chirp the user wants to delete.
    public function delete(User $user, Chirp $chirp): bool //returns true/false
    {
        //the current user (eg id 1) uses a method is() to compare the id to that of the chirp (eg chirp 1).
        return $user->is($chirp->user);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Chirp $chirp): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Chirp $chirp): bool
    {
        return false;
    }
}
