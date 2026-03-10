<?php

namespace App\Livewire\Admin;

use Flux;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AdminRolecontroller extends Component
{
    // This is the input for creating a new role
    #[Validate('required|string|min:3|unique:roles,name')]
    public $roleName = '';

    // This holds the list of all roles
    public $roles;
    public $permission;



    public function mount()
    {
        $this->roles = Role::whereNotIn('name', ['admin'])->get();
        $this->permission = Permission::all();
    }

    public function store()
    {
        // validate only the annotated properties
        $this->validate();

        // Create the role using the validated roleName
        Role::create(['name' => $this->roleName]);

        // Reset the input
        $this->reset('roleName');

        // Reload the roles list
        $this->roles = Role::all();

        session()->flash('message', 'Role created successfully.');
    }




    public function edit($roleId)
    {

        // dd($roleId);
        // validate only the annotated properties
        $this->validate();

        // Create the role using the validated roleName

        $role = Role::find($roleId);
        $role->update(['name' => $this->roleName]);

        // Reset the input
        $this->reset('roleName');

        // Reload the roles list
        $this->roles = Role::all();

        Flux::modals()->close();

        session()->flash('message', 'Role created successfully.');
    }


    public function confirmDelete($roleId)
    {

        $role = Role::find($roleId);
        $role->delete($role);
        Flux::modals()->close();
        session()->flash('message', 'Role deleted successfully.');
        return redirect(request()->header('referer'));
    }

    public function render()
    {
        return view('livewire.admin.admin-rolecontroller', [
            'roles' => $this->roles,
            'permission' => $this->permission
        ]);
    }
}
