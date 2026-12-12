<?php

namespace App\Repositories;

use App\Models\Permission;
use App\Interfaces\PermissionRepositoryInterface;

class PermissionRepository extends BaseRepository implements PermissionRepositoryInterface
{
    public function __construct(Permission $permission)
    {
        parent::__construct($permission);
    }

    /**
     * Get all Permissions including Parent and Child permissions
     *
     * @return array Array containing parent and child permissions
     */
    public function getAllPermissions()
    {
        // Fetch all permissions from the Permission model
        $childPermissions = Permission::all();

        // Filter the permissions to get the ones that don't have a parent (i.e., parent permissions)
        $parentPermissions = $childPermissions->whereNull('parent_id');

        // Return an array with two keys: 'parents' and 'children'
        // 'parents' contains all the parent permissions,
        // 'children' contains all permissions (both parents and children)
        return  [
            'parents' => $parentPermissions,  // Parent permissions
            'children' => $childPermissions,  // All permissions (parents + children)
        ];
    }

    /**
     * This function retrieves a permission by its ID.
     *
     * @param int permissionId The parameter `permissionId` is an integer that represents the unique identifier of
     * the permission that we want to retrieve from the database.
     *
     * @return A permission with the given ID is being returned.
     */
    public function getPermissionById(int $permissionId)
    {
        return Permission::find($permissionId);
    }

    /**
     * Create a new permission and attach parent and child permissions if provided.
     *
     * @param array $permissionName An array containing the name, parent_id, and children of the permission.
     * @return Permission The created permission object.
     */
    public function createPermission(array $permissionName)
    {
        // First, create the permission with the 'guard_name' as 'web' and the provided 'name'
        $permission = Permission::create([
            'guard_name' => 'web',  // Guard name for the permission (typically 'web' for web-based authentication)
            'name' => $permissionName['name']  // The name of the permission
        ]);

        // Check if there's a parent permission provided and it's not set to 'none'
        if (isset($permissionName['parent_id']) && $permissionName['parent_id'] != 'none') {
            // Find the parent permission by its ID
            $parent = Permission::find($permissionName['parent_id']);
            if ($parent) {
                // If the parent permission exists, append the newly created permission to the parent node
                $parent->appendNode($permission);
            }
        }

        // Handle children permissions if any are provided
        if (isset($permissionName['children']) && is_array($permissionName['children'])) {
            // Iterate over the list of child permission IDs
            foreach ($permissionName['children'] as $childId) {
                // Find each child permission by its ID
                $child = Permission::find($childId);
                if ($child) {
                    // If the child exists, append the child to the newly created permission (making it a parent for the child)
                    $permission->appendNode($child);
                }
            }
        }

        // Return the created permission object
        return $permission;
    }



    /**
     * Update a permission's details including its parent-child relationship.
     *
     * @param int $permissionId The ID of the permission to update.
     * @param array $permissionName An array containing the updated permission details (name, parent_id).
     * @return Permission The updated permission object.
     */
    public function updatePermission(int $permissionId, array $permissionName)
    {

        // Find the permission by ID or fail if not found
        $permission = Permission::findOrFail($permissionId);

        // Update the permission's name with the new name provided
        $permission->name = $permissionName['name'];

        // Check if a parent ID is provided and it's not set to 'none'
        if (isset($permissionName['parent_id']) && $permissionName['parent_id'] !== 'none') {
            // Find the parent permission by the provided parent_id
            $parent = Permission::find($permissionName['parent_id']);
            if ($parent) {
                // If the parent permission exists, append the current permission to the parent (making it a child)
                $parent->appendNode($permission);
            }
        } else {
            // If no parent or 'none' is provided, make this permission a root node (no parent)
            $permission->makeRoot();
        }

        // Save the updated permission details to the database
        $permission->save();

        // Return the updated permission object
        return $permission;
    }


    /**
     * Delete a permission by its ID.
     *
     * @param int $permissionId The ID of the permission to delete.
     * @return Permission The deleted permission object.
     */
    public function deletePermissionById(int $permissionId)
    {
        // Find the permission by ID or fail if not found
        $permission = Permission::findOrFail($permissionId);

        // Delete the permission from the database
        $permission->delete();

        // Return the deleted permission object
        return $permission;
    }



    /**
     * Retrieve all permissions (parents and children) from the request.
     *
     * @param \Illuminate\Http\Request $request The request object containing permission data.
     * @return array An array containing all parent and child permissions.
     */
    public function getAllPermisionFromRequest($request)
    {
        // Get the parent permissions from the request, defaulting to an empty array if not provided
        $parentPermissions = $request->input('parents', []);

        // Get the child permissions from the request, defaulting to an empty array if not provided
        $childPermissions = $request->input('children', []);

        // Merge both parent and child permissions into one array and return the result
        return array_merge($parentPermissions, $childPermissions);
    }
}
