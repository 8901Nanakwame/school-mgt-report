<?php

namespace App\Http\Controllers;
use App\Exports\exportStudent;


use App\Models\students;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Excel;

class exportStudentController extends Controller
{
   public function export()  {
        
  
     $user =  students::where('schools_id',1) ->get();
  
        return (new exportStudent($user) )->download('student.xlsx',Excel::XLSX) ;
    }
}
