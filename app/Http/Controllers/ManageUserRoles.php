<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class ManageUserRoles extends Controller
{

    public function index()
    {
        $all_users = User::all();

        return view('livewire.roles.manage-user-rolees',
        [
            'user' =>$all_users
            
        ]);
    }
  
        
}
