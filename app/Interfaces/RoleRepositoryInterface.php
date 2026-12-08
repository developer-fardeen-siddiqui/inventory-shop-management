<?php

namespace App\Interfaces;


interface RoleRepositoryInterface
{
    /**
     * Retrieve all roles from the system.
     *
     * @return array An array containing all roles.
     */
    public function getAllRoles();

    /**
     * Retrieve a role by its ID.
     *
     * @param int $roleId The ID of the role to retrieve.
     * @return Role The role object.
     */
    public function getRoleById(int $roleId);

    /**
     * Create a new role with associated permissions.
     *
     * @param array $roleDetails The details of the role to create (e.g., name, description).
     * @param mixed $permissions The permissions to associate with the role.
     * @return Role The newly created role object.
     */
    public function createRole(array $roleDetails, $permissions);

    /**
     * Update an existing role's details and associated permissions.
     *
     * @param int $roleId The ID of the role to update.
     * @param array $roleDetails The updated role details (e.g., roleid, permissions).
     * @param mixed $permissions The updated permissions to associate with the role.
     * @return Role The updated role object.
     */
    public function updateRole(int $roleId, array $roleDetails, $permissions);

    /**
     * Delete a role by its ID.
     *
     * @param int $roleId The ID of the role to delete.
     * @return Role The deleted role object.
     */
    public function deleteRoleById(int $roleId);
}
