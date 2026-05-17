<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Doctor;
use App\Models\Patient;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create a Doctor
        $doctorUser = User::create([
            'name' => 'Dr. Sarah Smith',
            'email' => 'doctor@example.com',
            'password' => Hash::make('password'),
            'role' => 'doctor',
        ]);

        Doctor::create([
            'user_id' => $doctorUser->id,
            'specialization' => 'Cardiologist',
            'qualification' => 'MBBS, MD',
            'experience_years' => 10,
            'contact_number' => '+1234567890',
        ]);

        // Create a Patient
        $patientUser = User::create([
            'name' => 'John Doe',
            'email' => 'patient@example.com',
            'password' => Hash::make('password'),
            'role' => 'patient',
        ]);

        Patient::create([
            'user_id' => $patientUser->id,
            'dob' => '1990-05-15',
            'gender' => 'Male',
            'blood_group' => 'O+',
            'address' => '123 Main St, Cityville',
            'contact_number' => '+0987654321',
            'medical_history' => 'No major past illnesses. Slightly elevated blood pressure.',
        ]);
    }
}
