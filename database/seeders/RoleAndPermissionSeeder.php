<?php

namespace Database\Seeders;

use App\Enums\PermissionsEunm;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleAndPermissionSeeder extends Seeder
{

    public function run(): void
    {
          $permisions = collect(PermissionsEunm::values())->map(function ($permission) {
            return ['name' => $permission];
          })->toArray();

            dd($permisions);
           Permission::upsert($permisions,['name']);
          $ownerRole= Role::firstOrCreate(['name'=>'owner']);
          $ownerRole->permissions()->sync(Permission::pluck('id')->toArray());
    }

}
