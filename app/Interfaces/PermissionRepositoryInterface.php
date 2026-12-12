<?php

namespace App\Interfaces;

interface PermissionRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Retrieve all permissions (parent and child).
     *
     * @return array An array of all permissions.
     */
    public function getAllPermissions();

    /**
     * Retrieve a permission by its ID.
     *
     * @param int $permissionId The ID of the permission to retrieve.
     * @return Permission The permission object.
     */
    public function getPermissionById(int $permissionId);

    /**
     * Create a new permission.
     *
     * @param array $permissionName The details of the permission to create (e.g., name, parent_id).
     * @return Permission The newly created permission object.
     */
    public function createPermission(array $permissionName);

    /**
     * Update an existing permission by its ID.
     *
     * @param int $permissionId The ID of the permission to update.
     * @param array $permissionName The updated permission details (e.g., name, parent_id).
     * @return Permission The updated permission object.
     */
    public function updatePermission(int $permissionId, array $permissionName);

    /**
     * Delete a permission by its ID.
     *
     * @param int $permissionId The ID of the permission to delete.
     * @return Permission The deleted permission object.
     */
    public function deletePermissionById(int $permissionId);

    /**
     * Retrieve all permissions (parent and child) from the request.
     *
     * @param \Illuminate\Http\Request $request The request object containing permission data.
     * @return array An array containing both parent and child permissions.
     */
    public function getAllPermisionFromRequest($request);
}
