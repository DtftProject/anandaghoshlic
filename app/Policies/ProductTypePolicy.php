<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\ProductType;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProductTypePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the admin can view any models.
     */
    public function viewAny(Admin $admin): bool
    {
        return $admin->can('view_any_product::types::product::type');
    }

    /**
     * Determine whether the admin can view the model.
     */
    public function view(Admin $admin, ProductType $productType): bool
    {
        return $admin->can('view_product::types::product::type');
    }

    /**
     * Determine whether the admin can create models.
     */
    public function create(Admin $admin): bool
    {
        return $admin->can('create_product::types::product::type');
    }

    /**
     * Determine whether the admin can update the model.
     */
    public function update(Admin $admin, ProductType $productType): bool
    {
        return $admin->can('update_product::types::product::type');
    }

    /**
     * Determine whether the admin can delete the model.
     */
    public function delete(Admin $admin, ProductType $productType): bool
    {
        return $admin->can('delete_product::types::product::type');
    }

    /**
     * Determine whether the admin can bulk delete.
     */
    public function deleteAny(Admin $admin): bool
    {
        return $admin->can('delete_any_product::types::product::type');
    }

    /**
     * Determine whether the admin can permanently delete.
     */
    public function forceDelete(Admin $admin, ProductType $productType): bool
    {
        return $admin->can('force_delete_product::types::product::type');
    }

    /**
     * Determine whether the admin can permanently bulk delete.
     */
    public function forceDeleteAny(Admin $admin): bool
    {
        return $admin->can('force_delete_any_product::types::product::type');
    }

    /**
     * Determine whether the admin can restore.
     */
    public function restore(Admin $admin, ProductType $productType): bool
    {
        return $admin->can('restore_product::types::product::type');
    }

    /**
     * Determine whether the admin can bulk restore.
     */
    public function restoreAny(Admin $admin): bool
    {
        return $admin->can('restore_any_product::types::product::type');
    }

    /**
     * Determine whether the admin can replicate.
     */
    public function replicate(Admin $admin, ProductType $productType): bool
    {
        return $admin->can('replicate_product::types::product::type');
    }

    /**
     * Determine whether the admin can reorder.
     */
    public function reorder(Admin $admin): bool
    {
        return $admin->can('reorder_product::types::product::type');
    }
}
