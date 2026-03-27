<?php

namespace App\Policies;

use App\Models\UnidadProductoServicio;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class UnidadProductoServicioPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(null | User $user, UnidadProductoServicio $unidadProductoServicio): bool
    {
        return true;
    }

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
    public function update(User $user, UnidadProductoServicio $unidadProductoServicio): bool
    {
        return true;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, UnidadProductoServicio $unidadProductoServicio): bool
    {
        return true;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, UnidadProductoServicio $unidadProductoServicio): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, UnidadProductoServicio $unidadProductoServicio): bool
    {
        return false;
    }
}
