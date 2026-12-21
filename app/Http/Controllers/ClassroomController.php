<?php

namespace App\Http\Controllers;

use App\Models\Classroom; 
use Illuminate\Http\Request; 
use Illuminate\Validation\Rule;

class ClassroomController extends Controller
{
    public function index() {
    return Classroom::with('homeroom', 'teachers', 'students')->orderBy('name')->get();
}

private function save(Request $r, Classroom $classroom) {
    $data = $r->validate([
        'name' => ['required', 'string', 'max:50', Rule::unique('classrooms')->ignore($classroom)],
       'homeroom_teacher_id' => ['required', 'exists:teachers,id',
            Rule::unique('classrooms', 'homeroom_teacher_id')->ignore($classroom)],
        'teacher_ids' => 'array',
        'teacher_ids.*' => 'exists:teachers,id',
    ]);
    $classroom->fill($data)->save();
    $classroom->teachers()->sync($data['teacher_ids'] ?? []);
    return $classroom->load('homeroom', 'teachers');
}

public function store(Request $r) { return $this->save($r, new Classroom); }
public function update(Request $r, Classroom $classroom) { return $this->save($r, $classroom); }

public function destroy(Classroom $classroom) {
    if ($classroom->students()->where('is_active', true)->exists()) {
        return response()->json(['message' => 'Kelas masih punya siswa aktif'], 422);
    }
    $classroom->delete();
    return response()->noContent();
}
}
