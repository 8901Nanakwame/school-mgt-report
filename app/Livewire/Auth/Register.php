<?php

namespace App\Livewire\Auth;

use App\Events\notifyAdmin;
use App\Models\schools;
use App\Models\teachers;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Jijunair\LaravelReferral\Models\Referral;
use Livewire\Attributes\Layout;
use Livewire\Component;
use PhpParser\Node\Scalar\MagicConst\Function_;





#[Layout('components.layouts.auth')]
class Register extends Component
{


    public  $referrer = [];
    public string $role;


    public string $first_name = '';
    public string $last_name = '';
    public string $other_name = '';


    public string $email = '';
    // public string $role_id= '';


    public string $password = '';

    public string $subject_teaching_type = '';


    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */

    public function mount()
    {
        if ($this->referrer) {
            $this->role = 'teacher';
        } else {
            $this->role = 'headmaster';
        }
    }
    public function register(): void
    {

        $validated = $this->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'other_name' => ['string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
'subject_teaching_type'=>['nullable','string'],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],

        ]);


        $validated['password'] = Hash::make($validated['password']);

        event(new Registered(($user = User::create($validated))));


        Auth::login($user);
        // assign of roles
        $user->assignRole($this->role === 'headmaster' ? 'admin' : $this->role);
        try {

            if ($this->role === 'teacher') {

                //referral

                $referrer = Cookie::get(key: config('referral.cookie_name'));
                $referrer = Referral::userByReferralCode($referrer);
                $school_id = $referrer->schools->id;
                $teacherRef = teachers::create(
                    [
                        'schools_id' => $school_id,
                        'user_id' => $user->id

                    ]
                );

                // creating relationship for school

                $user->schools->associate($school_id);
                $user->save();

                // defining event
                notifyAdmin::dispatch($user);

                //redirect

                $this->redirect(route('teacherDuty'));
            }
        } catch (\Throwable $th) {
            //throw $th;
            '';


        }
        if ($this->role === 'headmaster') {}
        auth()->user()->hasRole('teacher');
        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}
