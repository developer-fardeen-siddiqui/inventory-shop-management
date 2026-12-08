<?php

namespace App\Models;

use Kalnoy\Nestedset\NodeTrait;
use Spatie\Permission\Models\Permission as ModelsPermission;


class Permission extends ModelsPermission
{
    use NodeTrait;
        protected $fillable = [
        'name',
        'guard_name',
        'parent_id',
    ];
}
