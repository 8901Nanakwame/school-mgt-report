<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Spatie\Permission\Models\Role;

class AssigningOfRoles extends Component
{
    static function assignRolesTOPermission($roles,$permission)
    {
$role= role::findById($roles);
$role->givePermissionTo($permission);
$role->getAllPermissions();

        // return view('livewire.admin.assigning-of-roles');
    }
    static function revokeRolesTOPermission($roles,$permission)
    {
$role= role::findById($roles);
$role->revokePermissionTo($permission);
// dd($role->getAllPermissions());
// $role->syncPermissions(role::all());
$role->permissions;




        // return view('livewire.admin.assigning-of-roles');
    }
}
