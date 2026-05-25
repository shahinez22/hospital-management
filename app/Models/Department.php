<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = [
        'name', 'description', 'location', 'phone', 'email',
        'total_beds', 'available_beds', 'is_active', 'services',
    ];

    protected function casts(): array
    {
        return [
            'total_beds' => 'integer',
            'available_beds' => 'integer',
            'is_active' => 'boolean',
            'services' => 'array',
        ];
    }

    public function doctors(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Doctor::class);
    }

    public function appointments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Appointment::class);
    }
}
