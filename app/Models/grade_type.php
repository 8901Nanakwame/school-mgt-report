<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class grade_type extends Model
{
    /** @use HasFactory<\Database\Factories\GradeTypeFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
    ];


    public function schoolClasses()
    {
        return $this->belongsToMany(schoolClasses::class, 'grade_types_id', 'name');
    }
    public function subjects()
    {
        return $this->belongsToMany(Subjects::class, 'grade_types_id', 'name');
    }
    public function grade_marks()
    {
        return $this->belongsTo(grade_marks::class, 'grade_types_id', 'name');
    }


    public function getRouteKeyName()
    {
        return 'name';
    }


}
