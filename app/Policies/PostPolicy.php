<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

class PostPolicy
{
    use HandlesAuthorization;

    /**
     * Determinar si el usuario puede ver la lista de posts
     */
    public function viewAny(User $user): Response
    {
        return $user->can('ver posts')
            ? Response::allow()
            : Response::deny('No tienes permiso para ver posts.');
    }

    /**
     * Determinar si el usuario puede ver un post específico
     */
    public function view(User $user, Post $post): Response
    {
        return $user->can('ver posts')
            ? Response::allow()
            : Response::deny('No tienes permiso para ver este post.');
    }

    /**
     * Determinar si el usuario puede crear posts
     */
    public function create(User $user): Response
    {
        return $user->can('crear posts')
            ? Response::allow()
            : Response::deny('No tienes permiso para crear posts.');
    }

    /**
     * Determinar si el usuario puede actualizar un post
     */
    public function update(User $user, Post $post): Response
    {
        // Super-admin puede editar cualquier post
        if ($user->hasRole('super-admin')) {
            return Response::allow();
        }

        // Usuario debe tener permiso y ser el dueño del post
        if ($user->can('editar posts') && $user->id === $post->user_id) {
            return Response::allow();
        }

        return Response::deny('No tienes permiso para editar este post.');
    }

    /**
     * Determinar si el usuario puede eliminar un post
     */
    public function delete(User $user, Post $post): Response
    {
        // Super-admin puede eliminar cualquier post
        if ($user->hasRole('super-admin')) {
            return Response::allow();
        }

        // Usuario debe tener permiso y ser el dueño del post
        if ($user->can('eliminar posts') && $user->id === $post->user_id) {
            return Response::allow();
        }

        return Response::deny('No tienes permiso para eliminar este post.');
    }

    /**
     * Determinar si el usuario puede restaurar un post eliminado
     */
    public function restore(User $user, Post $post): Response
    {
        return $user->hasRole('super-admin')
            ? Response::allow()
            : Response::deny('Solo super-admin puede restaurar posts.');
    }

    /**
     * Determinar si el usuario puede eliminar permanentemente un post
     */
    public function forceDelete(User $user, Post $post): Response
    {
        return $user->hasRole('super-admin')
            ? Response::allow()
            : Response::deny('Solo super-admin puede eliminar permanentemente posts.');
    }
}
