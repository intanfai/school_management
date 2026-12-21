<?php

namespace App\Http\Controllers;

use App\Models\Student; 
use Illuminate\Http\Request; 
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index() { return Student::with('classroom')->orderBy('name')->get(); }

private function data(Request $r, ?Student $student = null) {
    return $r->validate([
        'nis' => ['required', 'string', 'max:30', Rule::unique('students')->ignore($student)],
        'name' => 'required|string|max:100',
        'is_active' => 'required|boolean',
        'classroom_id' => 'nullable|required_if_accepted:is_active|exists:classrooms,id',
    ]);
}

public function store(Request $r) { return Student::create($this->data($r)); }

public function update(Request $r, Student $student) {
    $student->update($this->data($r, $student));
    return $student;
}

public function destroy(Student $student) {
    $student->delete();
    return response()->noContent();
}
}
