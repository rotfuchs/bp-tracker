<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BloodPressure extends Model
{
    /** @use HasFactory<\Database\Factories\BloodPressureFactory> */
    use HasFactory;

    protected $fillable = [
        'systolic',
        'diastolic',
        'heart_rate',
        'measured_at',
    ];

    protected function casts(): array
    {
        return [
            'measured_at' => 'datetime',
        ];
    }
}
