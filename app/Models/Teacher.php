<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $fillable = ['nip', 'name', 'subject'];
    public function classrooms() { return $this->belongsToMany(Classroom::class); }
}
