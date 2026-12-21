<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TeacherController extends Controller
{
    public function index() { return Teacher::orderBy('name')->get(); }

    private function data(Request $r, ?Teacher $teacher = null)
    {
        return $r->validate([
            'nip' => ['required', 'string', 'max:30', Rule::unique('teachers')->ignore($teacher)],
            'name' => 'required|string|max:100',
            'subject' => 'required|string|max:100',
        ]);
    }

    public function store(Request $r) { return Teacher::create($this->data($r)); }

    public function update(Request $r, Teacher $teacher)
    {
        $teacher->update($this->data($r, $teacher));
        return $teacher;
    }

    public function destroy(Teacher $teacher)
    {
        if (Classroom::where('homeroom_teacher_id', $teacher->id)->exists()) {
            return response()->json(['message' => 'Guru masih menjadi wali kelas'], 422);
        }
        $teacher->delete();
        return response()->noContent();
    }
}