<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    use HandlesAuthorization;

    /**
     * Determinar si el usuario puede ver la lista de usuarios
     */
    public function viewAny(User $user): Response
    {
        return $user->can('ver usuarios')
            ? Response::allow()
            : Response::deny('No tienes permiso para ver usuarios.');
    }

    /**
     * Determinar si el usuario puede ver un usuario específico
     */
    public function view(User $user, User $model): Response
    {
        // Usuario puede verse a sí mismo O tiene permiso para ver usuarios
        if ($user->id === $model->id || $user->can('ver usuarios')) {
            return Response::allow();
        }

        return Response::deny('No tienes permiso para ver este usuario.');
    }

    /**
     * Determinar si el usuario puede crear usuarios
     */
    public function create(User $user): Response
    {
        return $user->can('crear usuarios')
            ? Response::allow()
            : Response::deny('No tienes permiso para crear usuarios.');
    }

    /**
     * Determinar si el usuario puede actualizar un usuario
     */
    public function update(User $user, User $model): Response
    {
        // Usuario puede actualizarse a sí mismo O tiene permiso para editar usuarios
        if ($user->id === $model->id || $user->can('editar usuarios')) {
            return Response::allow();
        }

        return Response::deny('No tienes permiso para editar este usuario.');
    }

    /**
     * Determinar si el usuario puede eliminar un usuario
     */
    public function delete(User $user, User $model): Response
    {
        // No puede eliminarse a sí mismo
        if ($user->id === $model->id) {
            return Response::deny('No puedes eliminar tu propio usuario.');
        }

        // Debe tener permiso para eliminar usuarios
        return $user->can('eliminar usuarios')
            ? Response::allow()
            : Response::deny('No tienes permiso para eliminar usuarios.');
    }

    /**
     * Determinar si el usuario puede restaurar un usuario eliminado
     */
    public function restore(User $user, User $model): Response
    {
        return $user->hasRole('super-admin')
            ? Response::allow()
            : Response::deny('Solo super-admin puede restaurar usuarios.');
    }

    /**
     * Determinar si el usuario puede eliminar permanentemente un usuario
     */
    public function forceDelete(User $user, User $model): Response
    {
        return $user->hasRole('super-admin')
            ? Response::allow()
            : Response::deny('Solo super-admin puede eliminar permanentemente usuarios.');
    }
}
