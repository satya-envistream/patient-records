<?php

namespace Database\Seeders;

use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@clinic.com'],
            ['name' => 'Admin', 'password' => bcrypt('password123')]
        );

        $patients = [
            ['name' => 'Rajesh Kumar', 'age' => 45, 'gender' => 'male', 'phone' => '9876543210', 'blood_group' => 'O+', 'address' => '123 Main Road, Delhi'],
            ['name' => 'Priya Sharma', 'age' => 32, 'gender' => 'female', 'phone' => '9876543211', 'blood_group' => 'A+', 'address' => '456 Park Street, Mumbai'],
            ['name' => 'Amit Patel', 'age' => 55, 'gender' => 'male', 'phone' => '9876543212', 'blood_group' => 'B+', 'address' => '789 Lake View, Bangalore'],
            ['name' => 'Sunita Devi', 'age' => 28, 'gender' => 'female', 'phone' => '9876543213', 'blood_group' => 'AB+', 'address' => '101 Hill Road, Pune'],
            ['name' => 'Vikram Singh', 'age' => 60, 'gender' => 'male', 'phone' => '9876543214', 'blood_group' => 'O-', 'address' => '202 River Side, Chennai'],
        ];

        foreach ($patients as $data) {
            $patient = Patient::create(array_merge($data, [
                'patient_id' => Patient::generatePatientId(),
                'registration_date' => now()->subDays(rand(1, 90)),
                'emergency_contact' => '9800000'.rand(100, 999),
            ]));

            for ($i = 0; $i < rand(2, 4); $i++) {
                MedicalRecord::create([
                    'patient_id' => $patient->id,
                    'visit_date' => now()->subDays(rand(1, 60)),
                    'diagnosis' => collect(['Fracture - Left Arm', 'ACL Tear', 'Muscle Strain', 'Spinal Disc Herniation', 'Rotator Cuff Injury', 'Knee Osteoarthritis'])->random(),
                    'prescription' => "1. Ibuprofen 400mg - Twice daily\n2. Calcium + Vitamin D3\n3. Physiotherapy - 3 times/week",
                    'doctor_remarks' => 'Patient showing improvement. Continue current treatment.',
                    'notes' => 'Follow up in 2 weeks.',
                ]);
            }
        }
    }
}
