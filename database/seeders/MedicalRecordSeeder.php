<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\MedicalRecord;
use Illuminate\Database\Seeder;

class MedicalRecordSeeder extends Seeder
{
    public function run(): void
    {
        $appointment1 = Appointment::where('status', 'confirmed')->first();
        $appointment2 = Appointment::where('status', 'confirmed')->skip(1)->first();

        $records = [
            [
                'patient_id' => $appointment1->patient_id,
                'doctor_id' => $appointment1->doctor_id,
                'type' => 'diagnosis',
                'title' => 'Initial Hypertension & Diabetes Assessment',
                'description' => 'Comprehensive evaluation of patient with newly diagnosed hypertension and pre-existing type 2 diabetes. Physical examination, vital signs monitoring, and lab work completed.',
                'diagnosis' => 'Stage 1 Hypertension (ICD-10: I10) with Type 2 Diabetes Mellitus (ICD-10: E11.9). Patient presents with elevated BP of 145/90 mmHg and HbA1c of 8.2%.',
                'treatment' => 'Continue Metformin 500mg twice daily. Start Lisinopril 10mg once daily. Implement lifestyle modifications including DASH diet, 30 minutes daily exercise, and sodium restriction.',
                'attachments' => [
                    ['name' => 'Lab_Report_HbA1c.pdf', 'type' => 'application/pdf', 'url' => '/storage/records/lab_hba1c_001.pdf'],
                    ['name' => 'ECG_Report.pdf', 'type' => 'application/pdf', 'url' => '/storage/records/ecg_001.pdf'],
                ],
                'is_confidential' => false,
                'hospital' => 'City General Hospital',
            ],
            [
                'patient_id' => $appointment2->patient_id,
                'doctor_id' => $appointment2->doctor_id,
                'type' => 'lab-report',
                'title' => 'Migraine Investigation - MRI & Blood Work Results',
                'description' => 'Neurological assessment and imaging results for patient with recurrent migraines. MRI brain and comprehensive blood panel completed to rule out secondary causes.',
                'diagnosis' => 'MRI brain shows no structural abnormalities. Blood work normal except for low Vitamin D levels (18 ng/mL). Diagnosis: Episodic Migraine without Aura (ICD-10: G43.009) with Vitamin D Deficiency (ICD-10: E55.9).',
                'treatment' => 'Start Sumatriptan 50mg for acute migraine attacks. Initiate Propranolol 40mg twice daily for prophylaxis. Vitamin D 2000 IU daily supplementation.',
                'attachments' => [
                    ['name' => 'MRI_Brain_Report.pdf', 'type' => 'application/pdf', 'url' => '/storage/records/mri_brain_001.pdf'],
                    ['name' => 'Blood_Work_Results.pdf', 'type' => 'application/pdf', 'url' => '/storage/records/blood_work_001.pdf'],
                ],
                'is_confidential' => false,
                'hospital' => 'City General Hospital',
            ],
        ];

        foreach ($records as $record) {
            MedicalRecord::create($record);
        }
    }
}
