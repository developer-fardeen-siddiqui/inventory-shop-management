<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\UserHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Shop\CreateShopRequest;
use App\Http\Requests\Admin\Shop\UpdateShopRequest;
use App\Repositories\ShopRepository;
use App\Repositories\UserRepository;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ShopController extends Controller
{
    public $shopRepository;
    public $userRepository;

    public function __construct(ShopRepository $shopRepository, UserRepository $userRepository)
    {
        $this->shopRepository = $shopRepository;
        $this->userRepository = $userRepository;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $businessTypes = config('constants.business_types');

        return view('admin.shop.create', compact('businessTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateShopRequest $request)
    {
        $requestData = $this->shopRepository->getDataFromRequest($request);
        try {
            if ($request->hasFile('shop_logo')) {
                $destinationPath = 'shop_pics';
                $requestData['shop_logo'] = basename(UserHelper::uploadImages($request->file('shop_logo'), $destinationPath));
            }
            DB::beginTransaction();
            $shop = $this->shopRepository->addData($requestData);
            if(!empty($shop->id)){
              $userDetails = [
                'shop_id' => $shop->id,
                'name' => $requestData['owner_name'],
                'email' => $requestData['owner_email'],
                'phone' => $requestData['owner_phone'],
                'date_of_birth' => $requestData['owner_dob'],
                'password' => Hash::make($requestData['owner_password']),
              ];
              $this->userRepository->addData($userDetails);
            }
            DB::commit();
            return redirect()->route('admin.dashboard.index')->with('message', trans('app.data_created', ['action' => __('labels.shop')]));
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateShopRequest $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
