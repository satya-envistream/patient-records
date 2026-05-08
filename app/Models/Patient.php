<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'name',
        'age',
        'gender',
        'phone',
        'address',
        'blood_group',
        'emergency_contact',
        'registration_date',
    ];

    protected $casts = [
        'registration_date' => 'date',
    ];

    public function medicalRecords(): HasMany
    {
        return $this->hasMany(MedicalRecord::class);
    }

    public static function generatePatientId(): string
    {
        $year = date('Y');
        $lastPatient = static::where('patient_id', 'like', "PAT-{$year}-%")
            ->orderByDesc('patient_id')
            ->first();

        if ($lastPatient) {
            $lastNumber = (int) substr($lastPatient->patient_id, -4);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        return sprintf('PAT-%s-%04d', $year, $nextNumber);
    }
}
