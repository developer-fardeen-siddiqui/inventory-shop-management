<?php

namespace App\Models;

use App\Traits\FormatsTimestamps;
use Kalnoy\Nestedset\NodeTrait;
use Spatie\Permission\Models\Permission as ModelsPermission;


class Permission extends ModelsPermission
{
    use NodeTrait, FormatsTimestamps;
        protected $fillable = [
        'name',
        'guard_name',
        'parent_id',
    ];
}
