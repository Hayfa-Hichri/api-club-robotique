<?php

namespace App\Policies;

use App\Models\Atelier;
use App\Models\User;

class AtelierPolicy
{
    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Atelier $atelier): bool
    {
        return $user->id === $atelier->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Atelier $atelier): bool
    {
        return $this->update($user, $atelier);
    }
}