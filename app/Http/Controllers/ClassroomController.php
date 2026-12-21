<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ClassroomController extends Controller
{
    public function index(Request $request)
{
    $user = $request->user();

    $query = Classroom::with(
        'homeroom',
        'teachers',
        'students'
    );

    if ($user->role === 'guru') {
        $teacher = $user->teacher;

        if (!$teacher) {
            return response()->json([]);
        }

        $query->where(function ($q) use ($teacher) {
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

    private function save(Request $r, Classroom $classroom)
    {
        $r->merge([
    'name' => trim($r->input('name') ?? ''),
]);

$exists = Classroom::whereRaw(
    'LOWER(TRIM(name)) = LOWER(?)',
    [$r->input('name')]
);

if ($classroom->exists) {
    $exists->where('id', '!=', $classroom->id);
}

if ($exists->exists()) {
    throw ValidationException::withMessages([
        'name' => 'Nama kelas sudah terdaftar.',
    ]);
}
        $data = $r->validate([
            'name' => [
    'required',
    'string',
    'max:50',
],

            'homeroom_teacher_id' => [
                'required',
                'integer',
                'exists:teachers,id',
                Rule::unique('classrooms', 'homeroom_teacher_id')
                    ->ignore($classroom),
            ],

            'teacher_ids' => [
                'nullable',
                'array',
            ],

            'teacher_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:teachers,id',
            ],

        ], [
            'name.required' => 'Nama kelas wajib diisi.',
            'name.unique' => 'Nama kelas sudah terdaftar.',
            'name.max' => 'Nama kelas maksimal 50 karakter.',

            'homeroom_teacher_id.required' =>
                'Wali kelas wajib dipilih.',

            'homeroom_teacher_id.exists' =>
                'Wali kelas tidak ditemukan.',

            'homeroom_teacher_id.unique' =>
                'Guru sudah menjadi wali kelas di kelas lain.',

            'teacher_ids.array' =>
                'Data guru pengajar tidak valid.',

            'teacher_ids.*.exists' =>
                'Guru pengajar tidak ditemukan.',

            'teacher_ids.*.distinct' =>
                'Guru pengajar tidak boleh duplikat.',
        ]);

        return DB::transaction(function () use ($classroom, $data) {

            $classroom->fill([
                'name' => $data['name'],
                'homeroom_teacher_id' => $data['homeroom_teacher_id'],
            ])->save();

            $classroom->teachers()->sync(
                $data['teacher_ids'] ?? []
            );

            return $classroom->load('homeroom', 'teachers');
        });
    }

    public function store(Request $r)
    {
        return $this->save($r, new Classroom);
    }

    public function update(Request $r, Classroom $classroom)
    {
        return $this->save($r, $classroom);
    }

    public function destroy(Classroom $classroom)
    {
        if ($classroom->students()->where('is_active', true)->exists()) {
            return response()->json([
                'message' => 'Kelas masih memiliki siswa aktif.'
            ], 422);
        }

        $classroom->delete();

        return response()->noContent();
    }
}