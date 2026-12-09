<?php

namespace App\Http\Controllers\Admin;


use Illuminate\Http\Request;
use App\DataTables\RolesDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Role\CreateRoleRequest;
use App\Http\Requests\Admin\Role\UpdateRoleRequest;
use App\Interfaces\RoleRepositoryInterface;
use App\Interfaces\PermissionRepositoryInterface;
use DB;
use Exception;



class RoleController extends Controller
{
    public $roleRepository;
    public $permissionRepository;

    public function __construct(RoleRepositoryInterface $roleRepository, PermissionRepositoryInterface $permissionRepository)
    {
        $this->roleRepository = $roleRepository;
        $this->permissionRepository = $permissionRepository;
        $this->middleware(['permission:role-list'], ['only' => ['index']]);
        $this->middleware(['permission:role-create'], ['only' => ['create', 'store']]);
        $this->middleware(['permission:role-edit'], ['only' => ['edit', 'update']]);
        $this->middleware(['permission:role-delete'], ['only' => ['destroy']]);
        $this->middleware(['permission:role-show'], ['only' => ['show']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(RolesDataTable $dataTable)
    {
        return $dataTable->render('admin.role.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $permissions = $this->permissionRepository->getAllPermissions();
        return view('admin.role.create', compact('permissions'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CreateRoleRequest $request)
    {
        $roleDetails = $request->only([
            'name',
        ]);
        try {


            // Begin a database transaction
            DB::beginTransaction();
            // crete role
            $permissions = $this->permissionRepository->getAllPermisionFromRequest($request);
            $this->roleRepository->createRole($roleDetails, $permissions);
            DB::commit();
            // Redirect with success message
            return redirect()
                ->route('admin.role.index')
                ->with('message', trans('app.data_created', ['action' => __('labels.role_permission')]));
        } catch (Exception $e) {
            // Rollback the transaction in case of an exception
            DB::rollBack();

            // Redirect back with error message and input data
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $role = $this->roleRepository->getRoleById(decrypt($id));
        $permissions = $this->permissionRepository->getAllPermissions();
        $rolePermissionIds = $role->permissions->pluck('id')->toArray();
        return view('admin.role.edit', compact('role', 'permissions', 'rolePermissionIds'));
    }



    /**
     * Show the details of a roles by their encrypted ID.

     * @param string $id The encrypted role ID
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $role = $this->roleRepository->getRoleById(decrypt($id));
        return view('admin.role.show', compact('role'));
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function update(UpdateRoleRequest $request, $id)
    {
        try {
            $roleDetails = $request->only([
                'name',
            ]);
            $parentPermissions = $request->input('parents', []);
            $childPermissions = $request->input('children', []);
            $permissions = array_merge($parentPermissions, $childPermissions);

            // Begin a database transaction
            DB::beginTransaction();

            // Update the role details
            $this->roleRepository->updateRole($id, $roleDetails, $permissions);

            // Commit the transaction
            DB::commit();

            return redirect()->route('admin.role.index')->with('message', trans('app.data_updated', ['action' => __('labels.role_permission')]));
        } catch (Exception $e) {
            // Rollback the transaction in case of an exception
            DB::rollBack();

            // Redirect back with error message and input data
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }




    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

        $role = $this->roleRepository->deleteRoleById(decrypt($id));
        if (!$role) {
            $role->permissions->delete();
        }
        return redirect()
            ->route('admin.role.index')
            ->with('message', trans('app.data_deleted', ['action' => __('labels.role_permission')]));
    }
}
