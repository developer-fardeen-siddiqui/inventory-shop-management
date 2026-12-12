<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\DataTables\UserDataTable;
use App\Enums\StatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\User\CreateUserRequest;
use App\Http\Requests\Admin\User\UpdateUserRequest;
use App\Helpers\UserHelper;
use App\Interfaces\RoleRepositoryInterface;
use App\Notifications\UserCreateNotification;
use App\Repositories\UserRepository;
use DB;
use Exception;


class UserController extends Controller
{
    public $profileRepository;
    public $roleRepository;
    public $userRepository;

    public function __construct(
        RoleRepositoryInterface $roleRepository,
        UserRepository $userRepository,
    ) {
        $this->roleRepository = $roleRepository;
        $this->userRepository = $userRepository;
        $this->middleware(['permission:user-list'], ['only' => ['index']]);
        $this->middleware(['permission:user-create'], ['only' => ['create', 'store']]);
        $this->middleware(['permission:user-edit'], ['only' => ['edit', 'update']]);
        $this->middleware(['permission:user-delete'], ['only' => ['destroy']]);
        $this->middleware(['permission:user-show'], ['only' => ['show']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(UserDataTable $dataTable)
    {
        return $dataTable->render('admin.users.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $roles = $this->roleRepository->getAllRoles()->pluck('name', 'id')->toArray();
        $statusOptions = StatusEnum::options();
        $defaultStatus = StatusEnum::ACTIVE->value;
        $genderOptions = ['male' => 'Male', 'female' => 'Female', 'other' => 'Other'];

        return view('admin.users.create', compact('roles', 'statusOptions', 'defaultStatus', 'genderOptions'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CreateUserRequest $request)
    {
        $requestData = $this->userRepository->getDataFromRequest($request);
        try {
            if ($request->hasFile('profile_pic')) {
                $destinationPath = 'profile_images';
                $requestData['profile_pic'] = basename(UserHelper::uploadImages($request->file('profile_pic'), $destinationPath));
            }
            DB::beginTransaction();
            $user = $this->userRepository->addData($requestData);
            $roleId = (int) $requestData['role'];
            if (isset($roleId)) {
                $user->assignRole($roleId);
            }
            DB::commit();

            // if (!empty($requestData['email'])) {
            //     $user->notify(new UserCreateNotification($requestData));
            // }
            return redirect()->route('admin.users.index')->with('message', trans('app.data_created', ['action' => __('labels.user')]));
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
        $roles = $this->roleRepository->getAllRoles()->pluck('name', 'id')->toArray();
        $user = $this->userRepository->getDataById(decrypt($id));
        $userRole = $user->roles->first();
        $statusOptions = StatusEnum::options();
        $genderOptions = ['male' => 'Male', 'female' => 'Female', 'other' => 'Other'];

        return view('admin.users.edit', compact('user', 'roles', 'userRole', 'statusOptions', 'genderOptions'));
    }



    /**
     * Show the details of an users by their encrypted ID.
     *
     * @param string $id The encrypted user ID
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $user = $this->userRepository->getDataById(decrypt($id));
        $user->load(['roles', 'createdBy:id,name', 'updatedBy:id,name']);
        $status = isset($user->status) ? StatusEnum::tryFrom((int) $user->status) : null;

        return view('admin.users.show', compact('user', 'status'));
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateUserRequest $request, $id)
    {
        $requestData = $this->userRepository->getDataFromRequest($request);
        try {
            if ($request->hasFile('profile_pic')) {
                $user = $this->userRepository->getDataById($id);
                $destinationPath = 'profile_images';
                $filename = $user->profile_pic;
                if (!empty($user->profile_pic)) {
                    UserHelper::deleteImages($destinationPath, $filename);
                }
                $requestData['profile_pic'] = basename(UserHelper::uploadImages($request->file('profile_pic'), $destinationPath));
            }
            DB::beginTransaction();
            $user = $this->userRepository->updateData($id, $requestData);
            $userRole = $user->roles->first();
            if (!empty($userRole)) {
                $user->removeRole($userRole);
            }
            $roleId = (int) $requestData['role'];
            $user->assignRole($roleId);

            DB::commit();
            return redirect()->route('admin.users.index')->with('message', trans('app.data_updated', ['action' => __('labels.user')]));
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
        $this->userRepository->deleteData(decrypt($id));
        return redirect()->route('admin.users.index')->with('message', trans('app.data_deleted', ['action' => __('labels.user')]));
    }
}
