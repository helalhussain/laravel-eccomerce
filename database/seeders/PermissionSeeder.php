<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $modules = [
            ['name' => 'Dashboard', 'permissions' => ['Show']],
            ['name' => 'Role', 'permissions' => ['Create', 'Show', 'Edit', 'Delete']],
            ['name' => 'Permission', 'permissions' => ['Show']],
            ['name' => 'Customer', 'permissions' => ['Create', 'Show', 'Edit', 'Delete']],
            ['name' => 'User', 'permissions' => ['Create', 'Show', 'Edit', 'Delete']],
            ['name' => 'Product', 'permissions' => ['Create', 'Show', 'Edit', 'Delete']],
            ['name' => 'Fitting', 'permissions' => ['Create', 'Show', 'Edit', 'Delete']],
            ['name' => 'Category', 'permissions' => ['Create', 'Show', 'Edit', 'Delete']],
            ['name' => 'Sub Category', 'permissions' => ['Create', 'Show', 'Edit', 'Delete']],
            ['name' => 'Size', 'permissions' => ['Create', 'Show', 'Edit', 'Delete']],
            ['name' => 'Color', 'permissions' => ['Create', 'Show', 'Edit', 'Delete']],
            ['name' => 'Stock', 'permissions' => ['Create', 'Show', 'Edit', 'Delete']],
            ['name' => 'Test', 'permissions' => ['Create', 'Show', 'Edit', 'Delete']],
            ['name' => 'Setting', 'permissions' => ['Edit']],
        ];

        foreach ($modules as $module) {
            $mod = Module::updateOrCreate(['name' => $module['name']]);

            foreach ($module['permissions'] as $permission) {
                $mod->permissions()->updateOrCreate([
                    'name' => "$permission {$module['name']}",
                    'slug' => strtolower($permission) . '_' . strtolower(str_replace(' ', '_', $module['name']))
                ]);
            }
        }

        Role::query()->find(1)->update(['permissions' => DB::table('permissions')->pluck('slug')->toArray()]);
    }
}
