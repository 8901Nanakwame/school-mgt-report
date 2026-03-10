<?php

namespace App\Models;

use App\CacheableModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Cache;

class students extends Model
{
  use HasFactory, Notifiable ;

  //  protected $guarded = [];
  protected $fillable = [
    'first_name',
    'last_name',
    'other_name',
    'schools_id',
    'schoolclasses_id',
    'gender',
    'academic_year',
    'attendance',
    'interest',
    'conduct',
    'attitude',
    'promoted',
    'teacher_remarks'
  ];


// protected $guarded = [];

  protected $hidden = [
    'password',
    'created_at',
    'updated_at'
  ];


//   protected $casts = [
//     'conduct'=>'array',
//     'interest'=>'array',
// ];

  const HEADING = [
    'id' => 'ID',
    'first_name' => 'FIRST NAME',
    'last_name' => 'LAST NAME',
    'other_name' => 'OTHER NAME',
    'schools_id' => 'sCHOOL ID',
    'schoolclasses_id' => 'SCHOOL CLASS ID',

    'gender' => 'GENDER ',
    'academic_year' => 'ACADEMIC YEAR'


  ];

  public function schools()
  {
    return  $this->HasOne(schools::class);
  }
  public function schoolclasses()
  {
    return  $this->HasOne(schoolclasses::class);
  }
  public function teachers()
  {
    return  $this->hasMany(teachers::class);
  }
  public function scores()
  {
    return  $this->hasMany(scores::class);
  }
  public function subjects()
  {
    return  $this->hasMany(subjects::class);
  }


  protected static function booted()
{
    static::created(function ($student) {
        Cache::forget("students_data_" . $student->schoolclasses_id);
    });

    static::updated(function ($student) {
        Cache::forget("students_data_" . $student->schoolclasses_id);
    });

    static::deleted(function ($student) {
        Cache::forget("students_data_" . $student->schoolclasses_id);
    });
}

}
