<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Teacher;
use App\Models\Classroom;
use App\Models\Student;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // =========================
        // ADMIN ACCOUNT
        // =========================

        User::updateOrCreate(
            ['email' => 'admin@sekolah.test'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // =========================
        // TEACHER ACCOUNT
        // =========================

        $guruUser = User::where('email', 'guru@sekolah.test')
            ->firstOrFail();


        // =========================
        // TEACHERS
        // =========================

        $teacher1 = Teacher::where('user_id', $guruUser->id)
            ->firstOrFail();

        $teacher2 = Teacher::where('nip', '2067')
            ->firstOrFail();

        // =========================
        // CLASSROOMS
        // =========================

        $classroom1 = Classroom::updateOrCreate(
            ['name' => 'X RPL 1'],
            ['homeroom_teacher_id' => $teacher1->id]
        );

        $classroom2 = Classroom::updateOrCreate(
            ['name' => 'X RPL 2'],
            ['homeroom_teacher_id' => $teacher2->id]
        );

        $classroom3 = Classroom::updateOrCreate(
            ['name' => 'XI RPL 1'],
            ['homeroom_teacher_id' => $teacher1->id]
        );

        // =========================
        // TEACHER - CLASSROOM RELATION
        // =========================

        $classroom1->teachers()->syncWithoutDetaching([
            $teacher1->id,
            $teacher2->id,
        ]);

        $classroom2->teachers()->syncWithoutDetaching([
            $teacher1->id,
            $teacher2->id,
        ]);

        $classroom3->teachers()->syncWithoutDetaching([
            $teacher1->id,
        ]);

        // =========================
        // STUDENTS
        // =========================

        $students = [
            [
                'nis' => '10001',
                'name' => 'Ahmad Fauzan',
                'classroom_id' => $classroom1->id,
                'is_active' => true,
            ],
            [
                'nis' => '10002',
                'name' => 'Siti Aisyah',
                'classroom_id' => $classroom1->id,
                'is_active' => true,
            ],
            [
                'nis' => '10003',
                'name' => 'Rizky Ramadhan',
                'classroom_id' => $classroom1->id,
                'is_active' => true,
            ],
            [
                'nis' => '10004',
                'name' => 'Nabila Putri',
                'classroom_id' => $classroom2->id,
                'is_active' => true,
            ],
            [
                'nis' => '10005',
                'name' => 'Dimas Saputra',
                'classroom_id' => $classroom2->id,
                'is_active' => true,
            ],
            [
                'nis' => '10006',
                'name' => 'Fitria Rahma',
                'classroom_id' => $classroom2->id,
                'is_active' => true,
            ],
            [
                'nis' => '10007',
                'name' => 'Bagas Aditya',
                'classroom_id' => $classroom3->id,
                'is_active' => true,
            ],
            [
                'nis' => '10008',
                'name' => 'Alya Maharani',
                'classroom_id' => $classroom3->id,
                'is_active' => true,
            ],
            [
                'nis' => '10009',
                'name' => 'Fajar Hidayat',
                'classroom_id' => $classroom3->id,
                'is_active' => true,
            ],
            [
                'nis' => '10010',
                'name' => 'Dinda Safitri',
                'classroom_id' => $classroom3->id,
                'is_active' => false,
            ],
        ];

        foreach ($students as $student) {
            Student::updateOrCreate(
                ['nis' => $student['nis']],
                $student
            );
        }
    }
}