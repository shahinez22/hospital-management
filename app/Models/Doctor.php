<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $fillable = [
        'user_id', 'specialization', 'license_number', 'qualifications',
        'experience', 'department_id', 'consultation_fee',
        'available_days', 'available_time_slots', 'max_patients_per_day',
        'rating', 'total_reviews', 'is_available', 'bio', 'languages',
    ];

    protected function casts(): array
    {
        return [
            'qualifications' => 'array',
            'available_days' => 'array',
            'available_time_slots' => 'array',
            'languages' => 'array',
            'consultation_fee' => 'decimal:2',
            'rating' => 'decimal:2',
            'experience' => 'integer',
            'max_patients_per_day' => 'integer',
            'total_reviews' => 'integer',
            'is_available' => 'boolean',
        ];
    }

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function department(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function appointments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function prescriptions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Prescription::class);
    }

    public function medicalRecords(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(MedicalRecord::class);
    }
}
