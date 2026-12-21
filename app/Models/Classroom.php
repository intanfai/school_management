<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classroom extends Model
{
    protected $fillable = ['name', 'homeroom_teacher_id'];
    public function homeroom() { return $this->belongsTo(Teacher::class, 'homeroom_teacher_id'); }
    public function teachers() { return $this->belongsToMany(Teacher::class); }
    public function students() { return $this->hasMany(Student::class); }
}
