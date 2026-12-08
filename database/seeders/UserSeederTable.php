<?php

namespace Database\Seeders;

use App\Enums\StatusEnum;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeederTable extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $superAdminUser = [
            'id'                => 1,
            'name'              => 'super admin',
            'email'             => 'sadmin@admin.com',
            'email_verified_at' => null,
            'date_of_birth'     => '1996-11-14',
            'password'          => 'Admin@123', //i.e Admin@123
            'phone_no'          => '01234567847',
            'profile_pic'       => null,
            'status'            => StatusEnum::ACTIVE->value,
            'remember_token'    => null,
            'created_at'        => now(),
            'updated_at'        => now(),
            'deleted_at'        => null,
        ];

        $superAdmin = User::create($superAdminUser);
        $superAdmin->assignRole(config('constants.super_admin_role_name'));

        //user  details
        $adminUser = [
            'id'                => 2,
            'name'              =>  'admin',
            'email'             => 'admin@admin.com',
            'email_verified_at' => null,
            'date_of_birth'     => '1998-11-14',
            'password'          => 'Admin@123', //i.e Admin@123
            'phone_no'      => '0123456789',
            'profile_pic'       => null,
            'status'            => StatusEnum::ACTIVE->value,
            'remember_token'    => null,
            'created_at'        => now(),
            'updated_at'        => now(),
            'deleted_at'        => null,
        ];
        $admin = User::create($adminUser);
        $admin->assignRole(config('constants.admin_role_name'));
    }
}
