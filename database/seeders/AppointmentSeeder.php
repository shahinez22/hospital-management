<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Database\Seeder;

class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        $doctor1 = Doctor::find(1);
        $doctor2 = Doctor::find(2);
        $doctor3 = Doctor::find(3);
        $patient1 = Patient::find(1);
        $patient2 = Patient::find(2);

        $appointments = [
            [
                'patient_id' => $patient1->id,
                'doctor_id' => $doctor1->id,
                'department_id' => $doctor1->department_id,
                'appointment_date' => now()->toDateString(),
                'appointment_time' => '10:00',
                'status' => 'confirmed',
                'type' => 'in-person',
                'reason' => 'Regular follow-up for blood pressure and diabetes management',
                'symptoms' => ['Mild headache', 'Dizziness', 'Fatigue'],
                'notes' => 'Patient has been on Metformin and Lisinopril. Check BP and HbA1c levels.',
                'queue_number' => 5,
                'is_emergency' => false,
            ],
            [
                'patient_id' => $patient2->id,
                'doctor_id' => $doctor2->id,
                'department_id' => $doctor2->department_id,
                'appointment_date' => now()->addDays(7)->toDateString(),
                'appointment_time' => '14:30',
                'status' => 'confirmed',
                'type' => 'video',
                'reason' => 'Consultation for recurring migraine episodes',
                'symptoms' => ['Severe headache on left side', 'Nausea', 'Sensitivity to light', 'Blurred vision'],
                'notes' => 'Video consultation. Patient reports increased frequency of migraines over the past month.',
                'queue_number' => null,
                'is_emergency' => false,
            ],
            [
                'patient_id' => $patient1->id,
                'doctor_id' => $doctor3->id,
                'department_id' => $doctor3->department_id,
                'appointment_date' => now()->addDays(3)->toDateString(),
                'appointment_time' => '09:00',
                'status' => 'pending',
                'type' => 'in-person',
                'reason' => 'Annual physical examination and health screening',
                'symptoms' => ['None specific - routine checkup'],
                'notes' => 'Comprehensive health screening including blood work, ECG, and general physical exam.',
                'queue_number' => null,
                'is_emergency' => false,
            ],
            [
                'patient_id' => $patient2->id,
                'doctor_id' => $doctor1->id,
                'department_id' => $doctor1->department_id,
                'appointment_date' => now()->addDays(14)->toDateString(),
                'appointment_time' => '11:00',
                'status' => 'pending',
                'type' => 'video',
                'reason' => 'Chest discomfort and shortness of breath evaluation',
                'symptoms' => ['Chest tightness', 'Shortness of breath during exertion', 'Palpitations'],
                'notes' => 'Video consultation for initial evaluation. May need to schedule in-person tests after consultation.',
                'queue_number' => null,
                'is_emergency' => false,
            ],
        ];

        foreach ($appointments as $appointment) {
            Appointment::create($appointment);
        }
    }
}
