<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // update all roles and permissions for super admin
        $superAdmin = \App\Models\User::where('email', 'admin@app.com')->first();
        $role = Role::where('name', 'Super Admin')->first();
        if (!$role) {
            //  create super admin roles
            $role = new Role();
            $role->name = 'Super Admin';
            $role->guard_name = 'web';
            $role->save();
        }

        $permissions = [
            'User' => [
                'Add User',
                'Edit User',
                'Show User',
                'List User',
                'Delete User'
            ],
            'Role' => [
                'Add Role',
                'Edit Role',
                'Show Role',
                'List Role',
                'Delete Role'
            ],
            'Page' => [
                'Add Page',
                'Edit Page',
                'Show Page',
                'List Page',
                'Delete Page'
            ],
            'Review' => [
                'Add Review',
                'Edit Review',
                'Show Review',
                'List Review',
                'Delete Review',
            ],
            'Newsletter' => [
                'List Newsletter',
            ],
            'Settings' => [
                'Site Settings'
            ],
            'Menu' => [
                'List Menu',
                'Add Menu Items',
            ]

        ];

        // Disable foreign key checks to truncate the table
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Truncate the permissions table
        DB::table('permissions')->truncate();

        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $permission_lists = [];
        // Populate the permissions table
        foreach ($permissions as $parent => $child) {
            // Create or update the parent permission
            $parent_data = \App\Models\Permission::updateOrCreate([
                'name' => $parent,
                'guard_name' => 'web'
            ]);

            $permission_lists[] = $parent;
            // Create or update the child permissions
            foreach ($child as $c) {
                \App\Models\Permission::updateOrCreate([
                    'name' => $c,
                    'guard_name' => 'web',
                ], [
                    'parent_id' => $parent_data->id
                ]);

                $permission_lists[] = $c;
            }
        }

        $role->syncPermissions($permission_lists);
        $superAdminRoles = $superAdmin->getRoleNames()->toArray(); // Returns a collection

        //super admin has roles "Super Admin" roles
        if (!in_array('Super Admin', $superAdminRoles)) {
            $superAdmin->syncRoles('Super Admin');
        }
    }
}
