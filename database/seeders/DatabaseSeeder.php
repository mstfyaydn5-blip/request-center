<?php

namespace Database\Seeders;

use App\Models\Department;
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
        // أقسام تجريبية
        $it = Department::firstOrCreate(['name' => 'تقنية المعلومات'], [
            'description' => 'الدعم الفني والأنظمة',
            'active' => true,
        ]);

        $hr = Department::firstOrCreate(['name' => 'الموارد البشرية'], [
            'description' => 'شؤون الموظفين',
            'active' => true,
        ]);

        // حساب أدمن تجريبي
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]
        );

        // حساب موظف تجريبي
        User::firstOrCreate(
            ['email' => 'employee@example.com'],
            [
                'name' => 'موظف تجريبي',
                'password' => bcrypt('password'),
                'role' => 'employee',
                'department_id' => $it->id,
            ]
        );
    }
}
