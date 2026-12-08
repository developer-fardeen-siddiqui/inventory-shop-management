<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UserHelper
{
    /**
     * function to get the logged in user data
     *
     * @return object
     */
    public static function getLoggedInUserData()
    {
        return Auth::user();
    }

    /**
     * function to upload the profile photo
     *
     * @param mixed $fileData
     * @return string
     */
    public static function uploadImages($fileData, $destinationPath)
    {
        if (!Storage::disk('public')->exists($destinationPath)) {
            Storage::disk('public')->makeDirectory($destinationPath);
        }
        return $fileData->store($destinationPath, 'public');
    }

    /**
     * function to delete the uploaded file
     *
     * @param object $user
     * @return void
     */
    public static function deleteImages($directory, $filename)
    {
        $filePath = $directory . '/' . $filename;

        if (Storage::disk('public')->exists($filePath)) {
            return Storage::disk('public')->delete($filePath);
        }

        return false;
    }

    /**
     * function to check whether the user is logged in or not
     *
     * @return boolean
     */
    public static function checkWhetherUserisLoggedInOrNot()
    {
        return Auth::check();
    }
}
