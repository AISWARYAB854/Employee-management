<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('ADMIN_PASSWORD');
        if (! $password) {
            throw new \RuntimeException('Set ADMIN_PASSWORD in .env before seeding.');
        }
        User::firstOrCreate(['email' => env('ADMIN_EMAIL', 'admin@example.com')], ['name' => 'Administrator', 'password' => Hash::make($password)]);
        foreach (['Engineering', 'Human Resources', 'Finance', 'Marketing'] as $name) {
            Department::firstOrCreate(compact('name'));
        }
        for ($i = 1; $i <= 23; $i++) {
            Employee::firstOrCreate(['email' => "employee{$i}@example.com"], ['name' => 'Employee '.str_pad((string) $i, 2, '0', STR_PAD_LEFT), 'phone' => '+91900000'.str_pad((string) $i, 4, '0', STR_PAD_LEFT), 'date_of_birth' => sprintf('%d-05-15', 1985 + $i % 15), 'gender' => $i % 2 ? 'Male' : 'Female', 'address' => 'Example address, India', 'department_id' => Department::orderBy('id')->skip(($i - 1) % 4)->first()->id]);
        }
    }
}
