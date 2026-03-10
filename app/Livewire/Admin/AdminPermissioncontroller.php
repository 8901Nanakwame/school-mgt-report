<?php

namespace App\Livewire\Admin;

use Flux;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Livewire\Admin\AssigningOfPermission;

class AdminPermissioncontroller extends Component
{



    #[Validate('required|string|max:255 |unique:permissions,name')]
    public $permissionName = '';

    #[Validate('required|string|max:255 |unique:permissions,name')]
    public $permissionNameEdit = '';

    // This holds the list of all permission
    public $permission;
    public $role;

    public function mount()
    {
        $this->permission = Permission::all();
        $this->role = Role::all();
    }

    public function store()
    {

        // validate only the annotated properties
         $validated = $this->validate([ 
            'permissionName' => 'required|string|max:255 |unique:permissions,name',
           
        ]);

        // Create the Permission using the validated permissionName
        Permission::create(['name' => $this->permissionName]);
        

        // Reset the input
        $this->reset('permissionName');

        // Reload the permission list
        $this->permission = Permission::all();

             Flux::modals()->close();

        session()->flash('message', 'Permission created successfully.');
    }




    public function edit($permissionId)
    {
        // dd($permissionId);
        // validate only the annotated properties

          $validated = $this->validate([ 
            'permissionNameEdit' => 'required|string|max:255 |unique:permissions,name',
           
        ]);
     

        // Create the Permission using the validated permissionName

        $Permission = Permission::find($permissionId);
        $Permission->update(['name' => $this->permissionNameEdit]);

        // Reset the input
        $this->reset('permissionNameEdit');

        // Reload the permission list
        $this->permission = Permission::all();

        Flux::modals()->close();

        session()->flash('message', 'Permission created successfully.');
    }


    public function confirmDelete($permissionId)
    {

        $Permission = Permission::find($permissionId);
        $Permission->delete($Permission);
        Flux::modals()->close();
        session()->flash('message', 'Permission deleted successfully.');
        return redirect(request()->header('referer'));
    }

    public function render()
    {
        return view('livewire.admin.admin-permissioncontroller', [
            'permission' => $this->permission,
            'role' => $this->role

        ]);
    }
}
