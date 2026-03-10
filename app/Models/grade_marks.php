<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class grade_marks extends Model
{
    protected $fillable = [
        "max",

        "scores_marks",
        "remarks",

        "schools_id",
        "grade_type_id",
    ];
    protected $casts = [
        "scores_marks" => "array",
        "remarks" => "array",
    ];

    public function grade_Type()
    {
        return $this->hasMany(grade_type::class, "grade_types", "id");
    }
}
