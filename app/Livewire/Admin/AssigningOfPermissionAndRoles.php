<?php

namespace App\Livewire\Admin;

use Livewire\Attributes\Validate;
use Livewire\Component;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

use function Livewire\Volt\mount;

class AssigningOfPermissionAndRoles extends Component
{
    public $roles;
    public $permissions;

    #[Validate('required')]
    public $permissionChecked;
    public function mount()  {
       $this->roles= Role::all();
       $this->permissions= permission::all();
    //   $test =Role::crossJoin('permissions')->get();
    //   dd($test);
       

    //    how t join to tables that as no relationship id 
// $role = Role::join('permissions', 'roles.name', '=', 'permissions.name')->select('roles.*', 'permissions.name')->get(); ;
// foreach($role as $roles){
//     dd($roles);
// }

    }


    
public function assignRolesToPermission($roleId,$permissionName )
{

AssigningOfRoles::assignRolesTOPermission($roleId,$permissionName);
return redirect(header('referer'))->back();
}
public function revokeRolesToPermission($roleId,$permissionName )
{

AssigningOfRoles::revokeRolesTOPermission($roleId,$permissionName);
}

    public function render()
    {
        return view('livewire.admin.assigning-of-permission-and-roles',
        ['roles' => $this->roles,
            'permissions' => $this->permissions]
        );
    }
}
