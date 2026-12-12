<?php

namespace App\Traits;

use App\Helpers\UserHelper;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
    }

    /**
     * Get the user who created this record.
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated this record.
     */
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
