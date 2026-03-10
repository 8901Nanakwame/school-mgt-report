<?php

namespace App\Livewire\Teacher;

use App\Models\schools;
use Illuminate\Support\Facades\Auth;

use Jijunair\LaravelReferral\Models\Referral;
use Livewire\Component;

class TeacherReferral extends Component
{

    public $referrerSchool;
    public function mount()
    {

        // seeking for error

        try {
            //code...
               $request = request();

        $referralCode = $request->cookie(config('referral.cookie_name'));
        
    

        // dd(referral::whereColumn('referral_code',operator: $referralCode)->get());
       
        $referrer = Referral::userByReferralCode($referralCode)?
        Referral::userByReferralCode($referralCode): 

        Referral::where('referral_code',operator: $referralCode)->get(); 

        $referrerSchool = schools::where('user_id', $referrer->id)->get();
;
$this->referrerSchool= $referrerSchool;


if(auth::user()){

    return redirect()->route('login');
}

 } catch (\Throwable $th) {
           
    return redirect()->route('login')->with('status','the reference link is invalid');
        }

    // return redirect()->route('register')->with('referrerSchool',$this->referrerSchool);

    }



    public function render()
    {

        return view('livewire.teacher.teacher-referral');
        // return view('livewire.auth.register');

    }
}
