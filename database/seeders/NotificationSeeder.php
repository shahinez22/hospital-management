<?php

namespace Database\Seeders;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        $doctor = User::where('email', 'doctor1@hospital.com')->first();
        $patient = User::where('email', 'patient1@test.com')->first();
        $admin = User::where('email', 'admin@hospital.com')->first();

        $notifications = [
            [
                'user_id' => $doctor->id,
                'type' => 'appointment_reminder',
                'title' => 'Upcoming Appointment Reminder',
                'message' => 'You have 3 appointments scheduled for tomorrow. Please review your schedule and prepare accordingly.',
                'is_read' => false,
                'read_at' => null,
                'link' => '/doctor/appointments',
                'priority' => 'high',
            ],
            [
                'user_id' => $patient->id,
                'type' => 'appointment_confirmed',
                'title' => 'Appointment Confirmed',
                'message' => 'Your appointment with Dr. John Smith has been confirmed for today at 10:00 AM. Please arrive 15 minutes early.',
                'is_read' => false,
                'read_at' => null,
                'link' => '/patient/appointments',
                'priority' => 'medium',
            ],
            [
                'user_id' => $admin->id,
                'type' => 'system_alert',
                'title' => 'Low Bed Availability Alert',
                'message' => 'Emergency Department is running at 60% bed capacity. Current available beds: 30 out of 50. Consider resource allocation.',
                'is_read' => false,
                'read_at' => null,
                'link' => '/admin/departments',
                'priority' => 'high',
            ],
        ];

        foreach ($notifications as $notification) {
            Notification::create($notification);
        }
    }
}
