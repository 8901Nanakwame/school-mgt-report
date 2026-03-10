<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id

 
 * @property int $user_id
 * @property int $schools_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|teachers newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|teachers newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|teachers query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|teachers whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|teachers whereFirstName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|teachers whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|teachers whereLastName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|teachers whereOtherName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|teachers whereSchoolsId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|teachers whereUpdatedAt($value)
 * @mixin \Eloquent
 * @mixin IdeHelperteachers
 */
class teachers extends Model
{
    /** @use HasFactory<\Database\Factories\teachersFactory> */
    use HasFactory;
    protected $guarded = [];

//relationships
public function user(){
    return $this->belongsTo(user::class,'user_id');
}
public function schools(){
    return $this->belongsTo(related: schools::class, foreignKey: 'schools_id');
}


// public function school()
// {
//     return $this->belongsTo(School::class, 'schools_id');
// }
public function subjects(){
    return $this->belongsToMany(Subjects::class,'teachers_id');

}
public function schoolClass(){
    return $this->belongsToMany(schoolclasses::class);

}

} 
