<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $cardiology = Department::where('name', 'Cardiology')->first();
        $neurology = Department::where('name', 'Neurology')->first();
        $pediatrics = Department::where('name', 'Pediatrics')->first();

        $doctor1 = User::where('email', 'doctor1@hospital.com')->first();
        $doctor2 = User::where('email', 'doctor2@hospital.com')->first();
        $doctor3 = User::where('email', 'doctor3@hospital.com')->first();

        $doctors = [
            [
                'user_id' => $doctor1->id,
                'specialization' => 'Interventional Cardiology',
                'license_number' => 'LIC-MC-2024-001',
                'qualifications' => ['MBBS', 'MD (Cardiology)', 'DM (Cardiology)'],
                'experience' => 15,
                'department_id' => $cardiology->id,
                'consultation_fee' => 200.00,
                'available_days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                'available_time_slots' => [
                    '09:00 - 10:00',
                    '10:00 - 11:00',
                    '11:00 - 12:00',
                    '14:00 - 15:00',
                    '15:00 - 16:00',
                ],
                'max_patients_per_day' => 20,
                'rating' => 4.8,
                'total_reviews' => 120,
                'is_available' => true,
                'bio' => 'Dr. John Smith is a highly experienced interventional cardiologist with over 15 years of expertise in managing complex cardiovascular conditions. He has performed over 2000 successful cardiac procedures.',
                'languages' => ['English', 'Urdu', 'Hindi'],
            ],
            [
                'user_id' => $doctor2->id,
                'specialization' => 'Pediatric Neurology',
                'license_number' => 'LIC-MC-2024-002',
                'qualifications' => ['MBBS', 'MD (Pediatrics)', 'DM (Neurology)'],
                'experience' => 10,
                'department_id' => $neurology->id,
                'consultation_fee' => 250.00,
                'available_days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                'available_time_slots' => [
                    '09:00 - 10:00',
                    '10:00 - 11:00',
                    '11:00 - 12:00',
                    '13:00 - 14:00',
                    '14:00 - 15:00',
                ],
                'max_patients_per_day' => 15,
                'rating' => 4.6,
                'total_reviews' => 85,
                'is_available' => true,
                'bio' => 'Dr. Emily Johnson is a dedicated neurologist specializing in pediatric neurology. She is known for her compassionate care and expertise in treating epilepsy, migraine, and neurodevelopmental disorders in children.',
                'languages' => ['English', 'Spanish', 'French'],
            ],
            [
                'user_id' => $doctor3->id,
                'specialization' => 'General Pediatrics',
                'license_number' => 'LIC-MC-2024-003',
                'qualifications' => ['MBBS', 'MD (Pediatrics)', 'Fellowship in Neonatology'],
                'experience' => 8,
                'department_id' => $pediatrics->id,
                'consultation_fee' => 150.00,
                'available_days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                'available_time_slots' => [
                    '08:00 - 09:00',
                    '09:00 - 10:00',
                    '10:00 - 11:00',
                    '11:00 - 12:00',
                    '15:00 - 16:00',
                ],
                'max_patients_per_day' => 25,
                'rating' => 4.7,
                'total_reviews' => 95,
                'is_available' => true,
                'bio' => 'Dr. Michael Brown is a compassionate pediatrician with extensive experience in child healthcare. He specializes in neonatal care, childhood vaccinations, and developmental assessments.',
                'languages' => ['English', 'Urdu'],
            ],
        ];

        foreach ($doctors as $doctor) {
            Doctor::create($doctor);
        }
    }
}
