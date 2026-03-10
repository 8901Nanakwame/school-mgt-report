<?php

namespace App\Http\Controllers;

use App\Exports\UsersExport;
use App\Models\User;
use Illuminate\Http\Request;

class excelController extends Controller
{
    

    public function export()
    {
        $user =  User::all() ;
        return Excel::download(new UsersExport($user),'hello.xlsx');
    }

}
