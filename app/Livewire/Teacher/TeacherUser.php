<?php

namespace App\Livewire\Teacher;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class TeacherUser extends Component
{
    public $referer;

    public function teacherProfile($referralCode)
    {

        $validation =    $this->validate(
            [
                'first_name' => ['required', 'string', 'max:255'],
                'last_name' => ['required', 'string', 'max:255'],
                'other_name' => ['string', 'max:255'],
                'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],

            ]
        );
    }


    public function generatingReferralCode($referrerId = null)
    {
        $user = Auth::user();
        //  $refer= $user->hasReferralAccount();
        $refer = !$user->hasReferralAccount()? $user->createReferralAccount($referrerId) : '';
        $refer = $user->referralAccount;
        return  $user->getReferralLink();
    }


    public function mount()
    {

       
        if  (  $user=auth()->user()->teachers-> first() ){
            # code...

         $user = $user ->schools->user_id;
      $user = User::find($user); 
          $this->referer = $user->getReferralLink();
             

        }else{
    
            $this->referer=$this->generatingReferralCode();
        }
// return compact($referer);
//   return view('livewire.teacher.teacher-user',compact($referer));

    }
    public function render()
    {
        return view('livewire.teacher.teacher-user');
        // return view('livewire.auth.register');
    }
}
    