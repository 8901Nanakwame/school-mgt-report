<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AssigningOfPermission extends Component
{

    public $role;
    static function assigningOfPermissionToUser($userid, $permissionData)
    {
        $user = User::find($userid);

        $Role = Role::all();
        $permissions = Permission::findByName($permissionData);
        $user->givePermissionTo($permissions);


        $permissions = $user->permissions;
    }

    static function deleteOfPermissionToUser($userid, $permissionData){
       $user = User::find($userid);

        $Role = Role::all();
        $permissions = Permission::findByName($permissionData);
        $user->revokePermissionTo($permissions);


        $permissions = $user->permissions;
    }


    public  function mount()
    {

      $this->role=  Role::all();



        // $this->assigningOfPermission();
    }

    public function render()
    {
        return view('livewire.admin.assigning-of-permission',
        
        ['roles'=>$this->role]
    
    );
    }
}
