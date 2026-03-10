<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
/**
 * @property int $id
 * @property string $name
 * @property int $user_id
 * @property string $location
 * @property string|null $logo
 * @property string $type
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\schoolclasses> $schoolclasses
 * @property-read int|null $schoolclasses_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\students> $students
 * @property-read int|null $students_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Subjects> $subjects
 * @property-read int|null $subjects_count
 * @property-read \App\Models\teacherClasses|null $teacherClasses
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\teachers> $teachers
 * @property-read int|null $teachers_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $user
 * @property-read int|null $user_count
 * @method static \Database\Factories\schoolsFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schools newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schools newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schools query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schools whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schools whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schools whereLocation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schools whereLogo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schools whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schools whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schools whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schools whereUserId($value)
 * @mixin \Eloquent
 * @mixin IdeHelperschools
 */
class schools extends Model
{
     use HasFactory, Notifiable;
    protected $fillable=[
        'user_id',
        'name',
        'location',
        'type',
        'logo'
    ];

    public function user()
{
    return $this->hasMany(user::class);
}
    public function subjects()
{
    return $this->hasMany(subjects::class);
}

public function teacherClasses()
{
    return $this->belongsTo(teacherClasses::class);
}

public function teachers()
{
    return $this->hasMany(teachers::class);
}
public function students()
{
    return $this->hasMany(students::class);
}
public function schoolclasses()
{
    return $this->hasMany(schoolClasses::class,'schools_id');
}


public function scores()
{
    return $this->hasMany(scores::class);
}




}
