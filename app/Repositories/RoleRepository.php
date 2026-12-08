<?php

namespace App\Repositories;

use App\Models\Role;
use App\Interfaces\RoleRepositoryInterface;

class RoleRepository implements RoleRepositoryInterface
{
    public function getAllRoles()
    {
        return Role::orderBy('created_at', 'DESC')->get();
    }

    /**
     * This function retrieves a permission by its ID.
     *
     * @param int permissionId The parameter `permissionId` is an integer that represents the unique identifier of
     * the permission that we want to retrieve from the database.
     *
     * @return A permission with the given ID is being returned.
     */
    public function getRoleById(int $roleId)
    {
        return Role::find($roleId);
    }

    public function createRole(array $roleDetails, $permissions)
    {
        // Check if the role already exists
        $role = Role::firstOrCreate(
            ['guard_name' => 'web', 'name' => $roleDetails['name']], // Look for role with these parameters
            ['guard_name' => 'web', 'name' => $roleDetails['name']] // If it doesn't exist, create this role
        );

        // Attach permissions if provided
        if (!empty($permissions)) {
            $role->permissions()->sync($permissions); // Sync ensures no duplicates, and replaces existing ones
        }

        return $role;
    }


    public function updateRole(int $roleId, array $roleDetails, $permissions)
    {
        $role = Role::findOrFail($roleId);
        $role->name = $roleDetails['name'];
        $role->save();
        $role->permissions()->sync($permissions);
        return $role;
    }

    public function deleteRoleById(int $roleId)
    {
        $role = Role::findOrFail($roleId);
        $role->delete();

        return $role;
    }
}
