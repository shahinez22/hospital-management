<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    protected $fillable = [
        'patient_id', 'doctor_id', 'appointment_id',
        'diagnosis', 'medicines', 'tests', 'notes',
        'follow_up_date', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'medicines' => 'array',
            'tests' => 'array',
            'follow_up_date' => 'date',
            'is_active' => 'boolean',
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

    public function appointment(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }
}
