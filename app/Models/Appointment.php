<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'patient_id', 'doctor_id', 'department_id',
        'appointment_date', 'appointment_time', 'status', 'type',
        'reason', 'symptoms', 'notes', 'cancellation_reason',
        'rescheduled_count', 'queue_number', 'is_emergency',
    ];

    protected function casts(): array
    {
        return [
            'appointment_date' => 'date',
            'symptoms' => 'array',
            'rescheduled_count' => 'integer',
            'queue_number' => 'integer',
            'is_emergency' => 'boolean',
        ];
    }

    public function patient(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function department(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function prescription(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Prescription::class);
    }

    public function billing(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Billing::class);
    }
}
