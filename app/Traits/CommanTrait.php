<?php

namespace App\Traits;

use App\Helpers\UserHelper;

trait CommanTrait
{
/**
     * function to save the logged in user as createdby
     *
     * @return void
     */
    protected static function booted()
    {
        static::creating(function ($model) {
            if (UserHelper::checkWhetherUserisLoggedInOrNot()) {
                $model->created_by = UserHelper::getLoggedInUserData()->id;
            }
        });

        static::updating(function ($model) {
            if (UserHelper::checkWhetherUserisLoggedInOrNot()) {
                $model->updated_by = UserHelper::getLoggedInUserData()->id;
            }
        });
    }}
