<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Billing;
use App\Models\Payment;
use Illuminate\Database\Seeder;

class BillingSeeder extends Seeder
{
    public function run(): void
    {
        $appointment1 = Appointment::where('status', 'confirmed')->first();
        $appointment2 = Appointment::where('status', 'confirmed')->skip(1)->first();

        $bills = [
            [
                'patient_id' => $appointment1->patient_id,
                'appointment_id' => $appointment1->id,
                'invoice_number' => 'INV-2024-001',
                'items' => [
                    [
                        'description' => 'Consultation Fee - Cardiology',
                        'quantity' => 1,
                        'unit_price' => 200.00,
                        'total' => 200.00,
                    ],
                    [
                        'description' => 'ECG Test',
                        'quantity' => 1,
                        'unit_price' => 75.00,
                        'total' => 75.00,
                    ],
                    [
                        'description' => 'Complete Blood Count (CBC)',
                        'quantity' => 1,
                        'unit_price' => 50.00,
                        'total' => 50.00,
                    ],
                    [
                        'description' => 'HbA1c Test',
                        'quantity' => 1,
                        'unit_price' => 60.00,
                        'total' => 60.00,
                    ],
                ],
                'subtotal' => 385.00,
                'tax' => 0.00,
                'discount' => 0.00,
                'total_amount' => 385.00,
                'paid_amount' => 385.00,
                'due_amount' => 0.00,
                'status' => 'paid',
                'payment_method' => 'credit_card',
                'due_date' => now()->addDays(30)->toDateString(),
                'notes' => 'Full payment received at time of service.',
            ],
            [
                'patient_id' => $appointment2->patient_id,
                'appointment_id' => $appointment2->id,
                'invoice_number' => 'INV-2024-002',
                'items' => [
                    [
                        'description' => 'Consultation Fee - Neurology',
                        'quantity' => 1,
                        'unit_price' => 250.00,
                        'total' => 250.00,
                    ],
                    [
                        'description' => 'MRI Brain Scan',
                        'quantity' => 1,
                        'unit_price' => 450.00,
                        'total' => 450.00,
                    ],
                    [
                        'description' => 'Blood Work Panel',
                        'quantity' => 1,
                        'unit_price' => 125.00,
                        'total' => 125.00,
                    ],
                ],
                'subtotal' => 825.00,
                'tax' => 0.00,
                'discount' => 0.00,
                'total_amount' => 825.00,
                'paid_amount' => 400.00,
                'due_amount' => 425.00,
                'status' => 'partial',
                'payment_method' => 'cash',
                'due_date' => now()->addDays(15)->toDateString(),
                'notes' => 'Partial payment of $400 received. Remaining $425 due within 15 days.',
            ],
        ];

        foreach ($bills as $billData) {
            $billing = Billing::create($billData);

            if ($billing->status === 'paid') {
                Payment::create([
                    'billing_id' => $billing->id,
                    'patient_id' => $billing->patient_id,
                    'amount' => $billing->paid_amount,
                    'payment_method' => 'credit_card',
                    'status' => 'completed',
                    'transaction_id' => 'TXN-' . strtoupper(bin2hex(random_bytes(8))),
                    'card_last_four' => '4242',
                    'notes' => 'Full payment at service',
                    'paid_at' => now(),
                ]);
            } elseif ($billing->status === 'partial') {
                Payment::create([
                    'billing_id' => $billing->id,
                    'patient_id' => $billing->patient_id,
                    'amount' => 400.00,
                    'payment_method' => 'cash',
                    'status' => 'completed',
                    'transaction_id' => 'TXN-' . strtoupper(bin2hex(random_bytes(8))),
                    'card_last_four' => null,
                    'notes' => 'Partial payment - cash',
                    'paid_at' => now(),
                ]);
            }
        }
    }
}
