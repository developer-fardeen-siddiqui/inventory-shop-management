<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\App;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{


    // public $profileRepository;

    // public function __construct(
    //     ProfileRepository $profileRepository,
    // ) {
    //     $this->profileRepository = $profileRepository;
    // }


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $statistics = [
        //     'totalProfile' => $this->profileRepository->getAllData()->count(),

        // ];
        return view('admin.dashboard.index');
    }



   
}
