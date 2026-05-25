<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Prescription;
use Illuminate\Database\Seeder;

class PrescriptionSeeder extends Seeder
{
    public function run(): void
    {
        $appointment1 = Appointment::where('status', 'confirmed')->first();
        $appointment2 = Appointment::where('status', 'confirmed')->skip(1)->first();

        $prescriptions = [
            [
                'patient_id' => $appointment1->patient_id,
                'doctor_id' => $appointment1->doctor_id,
                'appointment_id' => $appointment1->id,
                'diagnosis' => 'Essential hypertension with poorly controlled type 2 diabetes. HbA1c at 8.2%, BP 145/90.',
                'medicines' => [
                    [
                        'name' => 'Metformin',
                        'dosage' => '500mg',
                        'frequency' => 'Twice daily with meals',
                        'duration' => '30 days',
                        'instructions' => 'Take after breakfast and dinner. Monitor blood sugar levels regularly.',
                    ],
                    [
                        'name' => 'Lisinopril',
                        'dosage' => '10mg',
                        'frequency' => 'Once daily',
                        'duration' => '30 days',
                        'instructions' => 'Take in the morning. Report any persistent cough or dizziness.',
                    ],
                    [
                        'name' => 'Aspirin',
                        'dosage' => '81mg',
                        'frequency' => 'Once daily',
                        'duration' => '30 days',
                        'instructions' => 'Take with food to reduce stomach irritation.',
                    ],
                ],
                'tests' => ['Complete Blood Count', 'Lipid Profile', 'HbA1c', 'ECG', 'Kidney Function Test'],
                'notes' => 'Patient advised to follow DASH diet, reduce sodium intake, and exercise for at least 30 minutes daily.',
                'follow_up_date' => now()->addDays(30)->toDateString(),
                'is_active' => true,
            ],
            [
                'patient_id' => $appointment2->patient_id,
                'doctor_id' => $appointment2->doctor_id,
                'appointment_id' => $appointment2->id,
                'diagnosis' => 'Episodic migraine without aura. Patient experiences 3-4 migraine attacks per month with moderate to severe intensity.',
                'medicines' => [
                    [
                        'name' => 'Sumatriptan',
                        'dosage' => '50mg',
                        'frequency' => 'As needed at onset of migraine',
                        'duration' => '10 tablets',
                        'instructions' => 'Take one tablet at first sign of migraine. May repeat after 2 hours if no relief. Do not exceed 2 tablets in 24 hours.',
                    ],
                    [
                        'name' => 'Propranolol',
                        'dosage' => '40mg',
                        'frequency' => 'Twice daily',
                        'duration' => '90 days',
                        'instructions' => 'Take regularly for migraine prevention. Do not stop abruptly.',
                    ],
                    [
                        'name' => 'Vitamin B2 (Riboflavin)',
                        'dosage' => '400mg',
                        'frequency' => 'Once daily',
                        'duration' => '90 days',
                        'instructions' => 'Take with breakfast. May cause harmless bright yellow urine discoloration.',
                    ],
                ],
                'tests' => ['MRI Brain', 'Vitamin D Levels', 'Thyroid Function Test'],
                'notes' => 'Patient advised to maintain headache diary, identify triggers, ensure adequate sleep and hydration. Avoid known triggers such as bright lights and loud noise.',
                'follow_up_date' => now()->addDays(90)->toDateString(),
                'is_active' => true,
            ],
        ];

        foreach ($prescriptions as $prescription) {
            Prescription::create($prescription);
        }
    }
}
