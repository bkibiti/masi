<?php

namespace App\Support;

use Illuminate\Support\Collection;

/**
 * How permissions are grouped and explained on the Roles screen.
 * Every permission name used in the app belongs to one group here; any permission in the
 * database that isn't listed still shows up, under "Other", so nothing is ever hidden.
 */
class PermissionGroups
{
    /**
     * group key => [title, icon, [permission name => [label, help, needs (a permission it also needs)]]]
     */
    public const GROUPS = [
        'members' => ['Members', 'bi-people', [
            'View Members' => ['See members', 'Member list and each member\'s profile', null],
            'Manage Members' => ['Add and edit members', 'Create members, edit details, set up their logins', 'View Members'],
        ]],
        'contributions' => ['Contributions', 'bi-cash-stack', [
            'View Contributions' => ['See contributions', 'Contributions register and payment history', null],
            'Record Payments' => ['Record payments', 'Collect screen and new monthly-fee payments', 'View Contributions'],
            'Manage Payments' => ['Edit and delete payments', 'Correct or remove a recorded payment', 'View Contributions'],
            'Manage Fines' => ['Charge fines', 'Give a member a fine, e.g. meeting absence', 'View Members'],
        ]],
        'loans' => ['Loans', 'bi-cash-coin', [
            'View Loans' => ['See loans', 'Loans overview, loan list and each loan', null],
            'Manage Loans' => ['Create loan applications', 'Start an application for a member, manage its guarantors, or cancel it', 'View Loans'],
            'Approve Loans' => ['Approve or reject loans', 'Decide on applications waiting for approval', 'View Loans'],
            'Disburse Loans' => ['Release loan funds', 'Mark approved loans as paid out; correct release date', 'View Loans'],
            'Record Loan Repayments' => ['Record loan repayments', 'Payments that go towards a loan', 'View Loans'],
        ]],
        'money' => ['Expenses and other income', 'bi-wallet2', [
            'View Expenses' => ['See expenses', 'Expense history (their own entries only, unless the next one is ticked)', null],
            'View All Expenses' => ['See everyone\'s expenses', 'Also see and work on expenses recorded by other users', 'View Expenses'],
            'Add Expenses' => ['Record expenses', 'Add a new expense', 'View Expenses'],
            'Edit Expenses' => ['Edit expenses', 'Change a recorded expense', 'View Expenses'],
            'View Other Income' => ['See other income', 'Group income that isn\'t from a member', null],
            'Manage Other Income' => ['Record other income', 'Add, edit and delete other income', 'View Other Income'],
        ]],
        'reports' => ['Reports', 'bi-file-earmark-bar-graph', [
            'View Reports' => ['See and download reports', 'MASI 2002 Group status report', null],
        ]],
        'setup' => ['Setup', 'bi-sliders', [
            'View Contribution Settings' => ['See contribution settings', 'Monthly fee amounts and penalty rules', null],
            'Manage Contribution Settings' => ['Change contribution settings', null, 'View Contribution Settings'],
            'View Loan Types' => ['See loan types', 'Interest, limits and durations', null],
            'Manage Loan Types' => ['Change loan types', null, 'View Loan Types'],
            'View Fine Types' => ['See fine types', null, null],
            'Manage Fine Types' => ['Change fine types', null, 'View Fine Types'],
            'View Payment Methods' => ['See payment methods', 'For example M-Koba, bank deposit', null],
            'Manage Payment Methods' => ['Change payment methods', null, 'View Payment Methods'],
            'View Payment Types' => ['See payment types', null, null],
            'Manage Payment Types' => ['Change payment types', null, 'View Payment Types'],
            'View Expense Categories' => ['See expense categories', null, null],
            'Manage Expense Categories' => ['Change expense categories', null, 'View Expense Categories'],
            'View Reminders' => ['See reminders', null, null],
            'Add Reminders' => ['Add reminders', null, 'View Reminders'],
            'Edit Reminders' => ['Edit reminders', null, 'View Reminders'],
            'Delete Reminders' => ['Delete reminders', null, 'View Reminders'],
            'View Settings' => ['Change app settings', 'The Settings page', null],
        ]],
        'users' => ['Users and roles', 'bi-person-gear', [
            'View Users' => ['See users', null, null],
            'Manage Users' => ['Add and edit users', 'Create users, change roles, deactivate', 'View Users'],
            'View Roles' => ['See roles', null, null],
            'Manage Roles' => ['Add and edit roles', 'This screen', 'View Roles'],
        ]],
    ];

    /**
     * The permissions from the database arranged into groups, in display order.
     *
     * @param  Collection<int, \Spatie\Permission\Models\Permission>  $permissions
     * @return array<int, array{key: string, title: string, icon: string, items: array<int, array<string, mixed>>}>
     */
    public static function arrange(Collection $permissions): array
    {
        $byName = $permissions->keyBy('name');
        $used = [];
        $groups = [];

        foreach (self::GROUPS as $key => [$title, $icon, $items]) {
            $rows = [];
            foreach ($items as $name => [$label, $help, $needs]) {
                if (! $byName->has($name)) {
                    continue;
                }
                $used[] = $name;
                $rows[] = [
                    'id' => (int) $byName[$name]->id,
                    'name' => $name,
                    'label' => $label,
                    'help' => $help,
                    'needs' => $needs && $byName->has($needs) ? (int) $byName[$needs]->id : null,
                ];
            }
            if ($rows) {
                $groups[] = ['key' => $key, 'title' => $title, 'icon' => $icon, 'items' => $rows];
            }
        }

        $other = $permissions->reject(fn ($p) => in_array($p->name, $used, true))->sortBy('name');
        if ($other->isNotEmpty()) {
            $groups[] = ['key' => 'other', 'title' => 'Other', 'icon' => 'bi-three-dots', 'items' => $other->map(fn ($p) => [
                'id' => (int) $p->id, 'name' => $p->name, 'label' => $p->name, 'help' => null, 'needs' => null,
            ])->values()->all()];
        }

        return $groups;
    }
}
