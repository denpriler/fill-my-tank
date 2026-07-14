<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Seeds the baseline role/permission catalog shared across all companies.
 *
 * Roles and permissions are created with the permissions team id unset
 * (global), so a single "owner" role definition is reusable by every
 * company; the actual user↔role assignment is still scoped per company,
 * since Spatie Permission records the active team id at assignment time
 * (see SetPermissionsCompany middleware).
 *
 * NOTE: this is a bootstrap placeholder — the concrete permission list will
 * grow as each bounded context (Station Management, Queue & Booking, etc.)
 * is implemented.
 *
 * @see https://spatie.be/docs/laravel-permission/basic-usage/teams-permissions
 */
class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure roles/permissions below are created as team-agnostic
        // (global) catalog entries rather than scoped to whichever company
        // happens to be active in the current request/console context.
        app(PermissionRegistrar::class)->setPermissionsTeamId(null);

        $permissions = [
            'manage-company',
            'manage-stations',
            'manage-pumps',
            'manage-staff',
            'manage-bookings',
            'activate-pump',
            'view-reports',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        $role = Role::findOrCreate('owner');
        $role->syncPermissions($permissions);

        $role = Role::findOrCreate('station-manager');
        $role->syncPermissions([
            'manage-stations',
            'manage-pumps',
            'manage-staff',
            'manage-bookings',
            'activate-pump',
            'view-reports',
        ]);

        $role = Role::findOrCreate('attendant');
        $role->syncPermissions([
            'manage-bookings',
            'activate-pump',
        ]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
