<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @property-read \App\Models\schools|null $schools
 * @method static \Database\Factories\teacherClassesFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|teacherClasses newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|teacherClasses newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|teacherClasses query()
 * @mixin \Eloquent
 * @mixin IdeHelperteacherClasses
 */
class teacherClasses extends Model
{
  use HasFactory;
protected $fillable=[
    'name',
    'schoold_id'

];

public function schools()
{
  return  $this->HasOne(schools::class);
}
}
