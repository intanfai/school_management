<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Teacher::with('user');

        if ($user->role === 'guru') {
            $query->where('user_id', $user->id);
        } elseif ($user->role !== 'admin') {
            abort(403);
        }

        return $query->orderBy('name')->get();
    }

    private function data(Request $request, ?Teacher $teacher = null)
    {
        return $request->validate([
            'nip' => [
                'bail',
                'required',
                'string',
                'regex:/^[0-9]+$/',
                'max:30',
                Rule::unique('teachers', 'nip')->ignore($teacher),
            ],

            'name' => [
                'required',
                'string',
                'max:100',
            ],

            'subject' => [
                'required',
                'string',
                'max:100',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($teacher?->user_id),
            ],

            'password' => [
                $teacher?->user_id ? 'nullable' : 'required',
                'string',
                'min:8',
            ],
        ], [
            'nip.required' => 'NIP wajib diisi.',
            'nip.regex' => 'NIP hanya boleh berisi angka.',
            'nip.unique' => 'NIP sudah digunakan.',
            'name.required' => 'Nama guru wajib diisi.',
            'subject.required' => 'Mata pelajaran wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->role === 'admin', 403);

        $data = $this->data($request);

        return DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'guru',
            ]);

            $teacher = Teacher::create([
                'user_id' => $user->id,
                'nip' => $data['nip'],
                'name' => $data['name'],
                'subject' => $data['subject'],
            ]);

            return response()->json(
                $teacher->load('user'),
                201
            );
        });
    }

    public function update(Request $request, Teacher $teacher)
    {
        abort_unless($request->user()->role === 'admin', 403);

        $data = $this->data($request, $teacher);

        return DB::transaction(function () use ($data, $teacher) {
            $user = $teacher->user;

            if (!$user) {
                $user = new User();
                $user->role = 'guru';
            }

            $user->name = $data['name'];
            $user->email = $data['email'];

            if (!empty($data['password'])) {
                $user->password = $data['password'];
            }

            $user->save();

            $teacher->update([
                'user_id' => $user->id,
                'nip' => $data['nip'],
                'name' => $data['name'],
                'subject' => $data['subject'],
            ]);

            return $teacher->load('user');
        });
    }

    public function destroy(Teacher $teacher)
    {
        abort_unless(
            request()->user()->role === 'admin',
            403
        );

        if (Classroom::where(
            'homeroom_teacher_id',
            $teacher->id
        )->exists()) {
            return response()->json([
                'message' => 'Guru masih menjadi wali kelas.'
            ], 422);
        }

        $teacher->delete();

        return response()->noContent();
    }
}