<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin\Admin;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create or update admin account in admins table.
        $admin = Admin::updateOrCreate([
            'email' => 'admin@admin.com',
        ], [
            'name' => 'admin',
            'password' => Hash::make('admin123456'),
            'is_active' => true,
        ]);

        try {
            Artisan::call('shield:generate', ['--all' => true, '--panel' => 'admin', '--option' => 'permissions']);
        } catch (\Exception $e) {
            $this->command->error('Error generating Shield permissions: ' . $e->getMessage());

            return;
        }

        try {
            Artisan::call('shield:super-admin', ['--panel' => 'admin', '--user' => $admin->id]);
        } catch (\Exception $e) {
            // Fallback for environments that still contain mixed guard permissions.
            $this->assignSuperAdminRoleManually($admin);

            $this->command->warn('Shield super-admin command failed, fallback assignment applied: ' . $e->getMessage());
        }

        $this->command->info('Shield commands executed successfully.');

    }

    private function assignSuperAdminRoleManually(Admin $admin): void
    {
        $roleModel = config('permission.models.role');
        $permissionModel = config('permission.models.permission');
        $guardName = 'admin';
        $superAdminRoleName = config('filament-shield.super_admin.name', 'super_admin');

        $role = $roleModel::firstOrCreate([
            'name' => $superAdminRoleName,
            'guard_name' => $guardName,
        ]);

        $permissionIds = $permissionModel::query()
            ->where('guard_name', $guardName)
            ->pluck('id');

        $role->syncPermissions($permissionIds);
        $admin->syncRoles([$role]);
    }
}
