<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentMaterialProgress extends Model
{
    protected $fillable = ['student_name', 'student_class', 'material_id', 'completed_at'];

    protected $casts = ['completed_at' => 'datetime'];
}
