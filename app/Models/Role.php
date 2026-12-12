<?php

namespace App\Models;

use App\Traits\FormatsTimestamps;
use Spatie\Permission\Models\Role as ModelsRole;

class Role extends ModelsRole
{
    use FormatsTimestamps;

    protected $fillable = ['name', 'guard_name'];
}
