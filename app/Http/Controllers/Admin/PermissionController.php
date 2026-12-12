<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\PermissionDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Permission\CreatePermissionRequest;
use App\Http\Requests\Admin\Permission\UpdatePermissionRequest;
use App\Interfaces\PermissionRepositoryInterface;
use DB;
use Exception;

class PermissionController extends Controller
{
    public $permissionRepository;

    public function __construct(PermissionRepositoryInterface $permissionRepository)
    {
        $this->permissionRepository = $permissionRepository;
        $this->middleware(['permission:permission-list'], ['only' => ['index']]);
        $this->middleware(['permission:permission-create'], ['only' => ['create', 'store']]);
        $this->middleware(['permission:permission-edit'], ['only' => ['edit', 'update']]);
        $this->middleware(['permission:permission-delete'], ['only' => ['destroy']]);
        $this->middleware(['permission:permission-show'], ['only' => ['show']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(PermissionDataTable $dataTable)
    {
        return $dataTable->render('admin.permission.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $parentOptions = $this->permissionRepository
            ->getDataOnBasisOfFilter(['parent_id' => null], false)
            ->pluck('name', 'id')
            ->toArray();

        return view('admin.permission.create', compact('parentOptions'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CreatePermissionRequest $request)
    {
        $permissionDetails = $request->only([
            'name',
            'parent_id',
        ]);
        try {
            DB::beginTransaction();
            $this->permissionRepository->createPermission($permissionDetails);
            DB::commit();

            return redirect()
                ->route('admin.permission.index')
                ->with('message', trans('app.data_created', ['action' => __('labels.permission')]));
        } catch (Exception $e) {
            DB::rollBack();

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
        $permission = $this->permissionRepository->getPermissionById(decrypt($id));
        $parentOptions = $this->permissionRepository
            ->getDataOnBasisOfFilter(['parent_id' => null], false)
            ->where('id', '!=', $permission->id)
            ->pluck('name', 'id')
            ->toArray();

        return view('admin.permission.edit', compact('permission', 'parentOptions'));
    }


    /**
     * Show the details of a permissions by their encrypted ID.

     * @param string $id The encrypted permission ID
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $permission = $this->permissionRepository->getPermissionById(decrypt($id));
        return view('admin.permission.show', compact('permission'));
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdatePermissionRequest $request, $id)
    {
        $permissionDetails = $request->only([
            'name',
            'parent_id',
        ]);
        try {
            DB::beginTransaction();
            $this->permissionRepository->updatePermission($id, $permissionDetails);
            DB::commit();

            return redirect()
                ->route('admin.permission.index')
                ->with('message', trans('app.data_updated', ['action' => __('labels.permission')]));
        } catch (Exception $e) {
            DB::rollBack();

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

        $this->permissionRepository->deletePermissionById(decrypt($id));
        return redirect()
            ->route('admin.permission.index')
            ->with('message', trans('app.data_deleted', ['action' => __('labels.permission')]));
    }
}
