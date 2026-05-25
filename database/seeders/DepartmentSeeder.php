<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            [
                'name' => 'Cardiology',
                'description' => 'Diagnosis and treatment of heart and blood vessel disorders.',
                'location' => 'Floor 3, Block A',
                'phone' => '021-111-2221',
                'email' => 'cardiology@hospital.com',
                'total_beds' => 30,
                'available_beds' => 25,
                'is_active' => true,
                'services' => [
                    'ECG/EKG',
                    'Echocardiography',
                    'Stress Testing',
                    'Cardiac Catheterization',
                    'Holter Monitoring',
                    'Pacemaker Implantation',
                ],
            ],
            [
                'name' => 'Neurology',
                'description' => 'Diagnosis and treatment of nervous system disorders.',
                'location' => 'Floor 4, Block A',
                'phone' => '021-111-2222',
                'email' => 'neurology@hospital.com',
                'total_beds' => 25,
                'available_beds' => 20,
                'is_active' => true,
                'services' => [
                    'EEG',
                    'EMG/NCV',
                    'Brain MRI',
                    'Stroke Management',
                    'Headache Treatment',
                    'Memory Disorders Clinic',
                ],
            ],
            [
                'name' => 'Pediatrics',
                'description' => 'Medical care for infants, children, and adolescents.',
                'location' => 'Floor 2, Block B',
                'phone' => '021-111-2223',
                'email' => 'pediatrics@hospital.com',
                'total_beds' => 40,
                'available_beds' => 35,
                'is_active' => true,
                'services' => [
                    'Well-Child Visits',
                    'Vaccinations',
                    'Developmental Screening',
                    'Pediatric Emergency Care',
                    'Neonatal Care',
                    'Adolescent Medicine',
                ],
            ],
            [
                'name' => 'Orthopedics',
                'description' => 'Diagnosis and treatment of musculoskeletal system disorders.',
                'location' => 'Floor 3, Block B',
                'phone' => '021-111-2224',
                'email' => 'orthopedics@hospital.com',
                'total_beds' => 35,
                'available_beds' => 28,
                'is_active' => true,
                'services' => [
                    'Joint Replacement Surgery',
                    'Sports Medicine',
                    'Fracture Care',
                    'Spine Surgery',
                    'Arthroscopy',
                    'Physical Therapy',
                ],
            ],
            [
                'name' => 'Emergency',
                'description' => '24/7 emergency medical services for critical and urgent care.',
                'location' => 'Ground Floor',
                'phone' => '021-111-2225',
                'email' => 'emergency@hospital.com',
                'total_beds' => 50,
                'available_beds' => 30,
                'is_active' => true,
                'services' => [
                    'Trauma Care',
                    'Resuscitation',
                    'Emergency Surgery',
                    'Poison Control',
                    'Disaster Response',
                    'Critical Care Transport',
                ],
            ],
            [
                'name' => 'General Medicine',
                'description' => 'Comprehensive primary care for adults and internal medicine.',
                'location' => 'Floor 1, Block A',
                'phone' => '021-111-2226',
                'email' => 'generalmedicine@hospital.com',
                'total_beds' => 45,
                'available_beds' => 40,
                'is_active' => true,
                'services' => [
                    'Routine Check-ups',
                    'Chronic Disease Management',
                    'Health Screenings',
                    'Vaccinations',
                    'Minor Procedures',
                    'Nutrition Counseling',
                ],
            ],
        ];

        foreach ($departments as $department) {
            Department::create($department);
        }
    }
}
