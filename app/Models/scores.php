<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;


/**
 * @property int $id
 * @property string $exams
 * @property string|null $class_score
 * @property int $students_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \App\Models\students $students
 * @property-read \App\Models\Subjects|null $subject
 * @method static \Illuminate\Database\Eloquent\Builder<static>|scores newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|scores newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|scores query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|scores whereClassScore($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|scores whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|scores whereExams($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|scores whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|scores whereStudentsId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|scores whereUpdatedAt($value)
 * @mixin \Eloquent
 * @mixin IdeHelperscores
 */
class scores extends Model
{
        use HasFactory, Notifiable;
        protected $fillable=[
        'class_score',
        'exams_score',
        'students_id',
        'subjects_id',
            'total_scores',
            'position',

    ];

    public function students()
{
    return $this->belongsTo(students::class);
}

public function subject()
{
    return $this->hasone(subjects::class);
}
public function grade_marks()
{
    return $this->belongsToMany(grade_marks::class);
}
}
