<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\Blog;
use Illuminate\Auth\Access\HandlesAuthorization;

class BlogPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the admin can view any models.
     */
    public function viewAny(Admin $admin): bool
    {
        return $admin->can('view_any_blogs::blog');
    }

    /**
     * Determine whether the admin can view the model.
     */
    public function view(Admin $admin, Blog $blog): bool
    {
        return $admin->can('view_blogs::blog');
    }

    /**
     * Determine whether the admin can create models.
     */
    public function create(Admin $admin): bool
    {
        return $admin->can('create_blogs::blog');
    }

    /**
     * Determine whether the admin can update the model.
     */
    public function update(Admin $admin, Blog $blog): bool
    {
        return $admin->can('update_blogs::blog');
    }

    /**
     * Determine whether the admin can delete the model.
     */
    public function delete(Admin $admin, Blog $blog): bool
    {
        return $admin->can('delete_blogs::blog');
    }

    /**
     * Determine whether the admin can bulk delete.
     */
    public function deleteAny(Admin $admin): bool
    {
        return $admin->can('delete_any_blogs::blog');
    }

    /**
     * Determine whether the admin can permanently delete.
     */
    public function forceDelete(Admin $admin, Blog $blog): bool
    {
        return $admin->can('force_delete_blogs::blog');
    }

    /**
     * Determine whether the admin can permanently bulk delete.
     */
    public function forceDeleteAny(Admin $admin): bool
    {
        return $admin->can('force_delete_any_blogs::blog');
    }

    /**
     * Determine whether the admin can restore.
     */
    public function restore(Admin $admin, Blog $blog): bool
    {
        return $admin->can('restore_blogs::blog');
    }

    /**
     * Determine whether the admin can bulk restore.
     */
    public function restoreAny(Admin $admin): bool
    {
        return $admin->can('restore_any_blogs::blog');
    }

    /**
     * Determine whether the admin can replicate.
     */
    public function replicate(Admin $admin, Blog $blog): bool
    {
        return $admin->can('replicate_blogs::blog');
    }

    /**
     * Determine whether the admin can reorder.
     */
    public function reorder(Admin $admin): bool
    {
        return $admin->can('reorder_blogs::blog');
    }
}
