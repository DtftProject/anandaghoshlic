<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\Event;
use Illuminate\Auth\Access\HandlesAuthorization;

class EventPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the admin can view any models.
     */
    public function viewAny(Admin $admin): bool
    {
        return $admin->can('view_any_events::event');
    }

    /**
     * Determine whether the admin can view the model.
     */
    public function view(Admin $admin, Event $event): bool
    {
        return $admin->can('view_events::event');
    }

    /**
     * Determine whether the admin can create models.
     */
    public function create(Admin $admin): bool
    {
        return $admin->can('create_events::event');
    }

    /**
     * Determine whether the admin can update the model.
     */
    public function update(Admin $admin, Event $event): bool
    {
        return $admin->can('update_events::event');
    }

    /**
     * Determine whether the admin can delete the model.
     */
    public function delete(Admin $admin, Event $event): bool
    {
        return $admin->can('delete_events::event');
    }

    /**
     * Determine whether the admin can bulk delete.
     */
    public function deleteAny(Admin $admin): bool
    {
        return $admin->can('delete_any_events::event');
    }

    /**
     * Determine whether the admin can permanently delete.
     */
    public function forceDelete(Admin $admin, Event $event): bool
    {
        return $admin->can('force_delete_events::event');
    }

    /**
     * Determine whether the admin can permanently bulk delete.
     */
    public function forceDeleteAny(Admin $admin): bool
    {
        return $admin->can('force_delete_any_events::event');
    }

    /**
     * Determine whether the admin can restore.
     */
    public function restore(Admin $admin, Event $event): bool
    {
        return $admin->can('restore_events::event');
    }

    /**
     * Determine whether the admin can bulk restore.
     */
    public function restoreAny(Admin $admin): bool
    {
        return $admin->can('restore_any_events::event');
    }

    /**
     * Determine whether the admin can replicate.
     */
    public function replicate(Admin $admin, Event $event): bool
    {
        return $admin->can('replicate_events::event');
    }

    /**
     * Determine whether the admin can reorder.
     */
    public function reorder(Admin $admin): bool
    {
        return $admin->can('reorder_events::event');
    }
}
