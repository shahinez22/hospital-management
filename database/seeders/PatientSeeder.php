<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Seeder;

class PatientSeeder extends Seeder
{
    public function run(): void
    {
        $patient1 = User::where('email', 'patient1@test.com')->first();
        $patient2 = User::where('email', 'patient2@test.com')->first();

        $patients = [
            [
                'user_id' => $patient1->id,
                'blood_group' => 'O+',
                'allergies' => ['Penicillin', 'Pollen', 'Dust Mites'],
                'chronic_conditions' => ['Type 2 Diabetes', 'Hypertension'],
                'medications' => ['Metformin 500mg', 'Lisinopril 10mg'],
                'emergency_contact' => [
                    'name' => 'Jane Patient',
                    'relationship' => 'Spouse',
                    'phone' => '021-111-2001',
                ],
                'insurance_provider' => 'United HealthCare',
                'insurance_number' => 'UHC-2024-78901',
                'height' => 175.00,
                'weight' => 82.00,
            ],
            [
                'user_id' => $patient2->id,
                'blood_group' => 'A+',
                'allergies' => ['Sulfa Drugs', 'Shellfish', 'Latex'],
                'chronic_conditions' => ['Asthma'],
                'medications' => ['Albuterol Inhaler', 'Montelukast 10mg'],
                'emergency_contact' => [
                    'name' => 'Mark Johnson',
                    'relationship' => 'Brother',
                    'phone' => '021-111-2002',
                ],
                'insurance_provider' => 'Blue Cross Blue Shield',
                'insurance_number' => 'BCBS-2024-45678',
                'height' => 165.00,
                'weight' => 60.00,
            ],
        ];

        foreach ($patients as $patient) {
            Patient::create($patient);
        }
    }
}
