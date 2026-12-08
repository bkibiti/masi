<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\PermissionRegistrar;

/**
 * Tidies the permission list for the new grouped Roles screen.
 *
 * 1. "View Expense Management" only switched the Expenses menu on; "View Expenses" does the same
 *    job. Roles that had the first get the second, then the first is removed.
 * 2. "View Advanced Dashboard" actually means "see expenses recorded by other users": renamed
 *    to "View All Expenses" (role assignments are kept, the row is renamed in place).
 * 3. Permissions that nothing in the app checks are removed: View Expense Reports (old report),
 *    Manage Settings, View Dashboard (the dashboard is open to everyone), View Fines, and the
 *    menu-only umbrellas View User Management and View Masters.
 */
return new class extends Migration
{
    private const UNUSED = [
        'View Expense Management',
        'View Expense Reports',
        'Manage Settings',
        'View Dashboard',
        'View Fines',
        'View User Management',
        'View Masters',
    ];

    public function up(): void
    {
        $id = fn (string $name) => DB::table('permissions')->where('name', $name)->where('guard_name', 'web')->value('id');

        // 1. Carry "View Expense Management" over to "View Expenses".
        $old = $id('View Expense Management');
        $new = $id('View Expenses');
        if ($old && $new) {
            $roleIds = DB::table('role_has_permissions')->where('permission_id', $old)->pluck('role_id');
            foreach ($roleIds as $roleId) {
                DB::table('role_has_permissions')->insertOrIgnore(['permission_id' => $new, 'role_id' => $roleId]);
            }
        }

        // 2. Rename, keeping who has it.
        if ($id('View Advanced Dashboard') && ! $id('View All Expenses')) {
            DB::table('permissions')->where('name', 'View Advanced Dashboard')->update(['name' => 'View All Expenses', 'updated_at' => now()]);
        }

        // 3. Remove the unused ones.
        $ids = DB::table('permissions')->whereIn('name', self::UNUSED)->pluck('id');
        if ($ids->isNotEmpty()) {
            DB::table('role_has_permissions')->whereIn('permission_id', $ids)->delete();
            DB::table('model_has_permissions')->whereIn('permission_id', $ids)->delete();
            DB::table('permissions')->whereIn('id', $ids)->delete();
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        DB::table('permissions')->where('name', 'View All Expenses')->update(['name' => 'View Advanced Dashboard', 'updated_at' => now()]);

        foreach (self::UNUSED as $name) {
            DB::table('permissions')->updateOrInsert(
                ['name' => $name, 'guard_name' => 'web'],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
