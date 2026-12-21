<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Student::with('classroom');

        if ($user->role === 'guru') {
            $teacher = $user->teacher;

            if (!$teacher) {
                return response()->json([]);
            }

            $query->whereHas('classroom', function ($q) use ($teacher) {
                $q->where('homeroom_teacher_id', $teacher->id)
                    ->orWhereHas('teachers', function ($q) use ($teacher) {
                        $q->where('teachers.id', $teacher->id);
                    });
            });
        } elseif ($user->role !== 'admin') {
            abort(403);
        }

        return $query->orderBy('name')->get();
    }

    private function data(Request $r, ?Student $student = null)
    {
        return $r->validate([
            'nis' => [
                'bail',
                'required',
                'string',
                'regex:/^[0-9]+$/',
                'max:30',
                Rule::unique('students')->ignore($student),
            ],

            'name' => [
                'required',
                'string',
                'max:100',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],

            'classroom_id' => [
                'nullable',
                'required_if_accepted:is_active',
                'exists:classrooms,id',
            ],

        ], [
            'nis.required' => 'NIS wajib diisi.',
            'nis.regex' => 'NIS hanya boleh berisi angka.',
            'nis.unique' => 'NIS sudah terdaftar.',
            'nis.max' => 'NIS maksimal 30 digit.',

            'name.required' => 'Nama siswa wajib diisi.',
            'name.max' => 'Nama siswa maksimal 100 karakter.',

            'is_active.required' => 'Status siswa wajib dipilih.',
            'is_active.boolean' => 'Status siswa tidak valid.',

            'classroom_id.required_if_accepted' =>
                'Kelas wajib dipilih untuk siswa aktif.',

            'classroom_id.exists' => 'Kelas tidak ditemukan.',
        ]);
    }

    public function store(Request $r)
    {
        return Student::create($this->data($r));
    }

    public function update(Request $r, Student $student)
    {
        $student->update($this->data($r, $student));

        return $student;
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return response()->noContent();
    }
}