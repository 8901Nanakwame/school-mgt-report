<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
 use Illuminate\Database\Eloquent\Relations\HasOne;
 use Illuminate\Database\Eloquent\Factories\HasFactory;
 use Illuminate\Foundation\Auth\User;
 use Illuminate\Notifications\Notifiable;
/**
 * @mixin IdeHelperSubjects
 */
class Subjects extends Model
{
     use HasFactory, Notifiable;
    protected $guarded =[];
  

    public function user()
    {
        return $this->hasOne(user::class);
    }


    public function schoolclasses()
    {
        return $this->hasMany(schoolClasses::class, 'schoolclasses_id');
    }
    public function schools()
    {
        return $this->belongsTo(schools::class);
    }
    public function score()
    {
        return $this->hasmany(scores::class);
    }
    public function teachers()
    {
        return $this->belongsToMany(teachers::class);
    }
    public function gradeType()
    {
        return $this->belongsToMany(teachers::class);
    }
}
