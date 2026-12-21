<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach (['admin', 'guru'] as $role) {
            \App\Models\User::firstOrNew(['email' => "$role@sekolah.test"])
                ->forceFill([
                    'name' => ucfirst($role),
                    'password' => bcrypt('password'),
                    'role' => $role,
                ])->save();
        }
    }
}
