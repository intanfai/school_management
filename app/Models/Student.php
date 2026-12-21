<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['nis', 'name', 'classroom_id', 'is_active'];
    public function classroom() { return $this->belongsTo(Classroom::class); }
}
