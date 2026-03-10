<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

/**
 * @property int $id
 * @property string $name
 * @property int|null $schools_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \App\Models\schools|null $school
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Subjects> $subjects
 * @property-read int|null $subjects_count
 * @method static \Database\Factories\schoolclassesFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schoolclasses newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schoolclasses newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schoolclasses query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schoolclasses whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schoolclasses whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schoolclasses whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schoolclasses whereSchoolsId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schoolclasses whereUpdatedAt($value)
 * @mixin \Eloquent
 * @mixin IdeHelperschoolclasses
 */
class schoolclasses extends Model
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'schools_id',
        'grade_type_id',
    ];

    public function schools()
    {
        return $this->belongsTo(schools::class, 'schools_id');
    }

    public function subjects()
    {
        return $this->hasMany(Subjects::class,'schoolclasses_id');
    }
    public function students()
    {
        return $this->hasMany(students::class);
    }
    public function teachers()
    {
        return $this->belongsToMany(teachers::class,'teachers_id');
    }
    
        public function gradeType()
    {
        return $this->belongsToMany(grade_type::class);
    }


}
