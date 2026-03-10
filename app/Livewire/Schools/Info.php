<?php

namespace App\Livewire\Schools;

use App\Models\schools;
use App\Models\teachers;
use Illuminate\Database\Eloquent\Relations\Relation;
use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use PhpParser\Node\Stmt\Catch_;
use PhpParser\Node\Stmt\TryCatch;

class Info extends Component
{
  public  string $name = "";
  public  string $type = "";
  public  string $location = "";
  public  string $logo = "";
  public $error;
  public function mount(): void
  {
    try {
      //code...

      $user = Auth::user();

      $schools = null;
      if ($user->hasRole('teacher')) {



        $schools = $user->teachers->first();

        $schools = $schools?->schoolS ?? collect();
        // dd('not a teacher');
      } else {
        // dd('not a teacher');
        $schools = $user->schools;
      }
      $this->name = $schools->name;



      $this->type = $schools->type;
      $this->location = $schools->location;
      $this->logo = $schools->logo;
    } catch (\Throwable $th) {
      $this->error = " create a school";
    }
  }


  public function render()
  {
    return view('livewire.schools.info');
  }
}
