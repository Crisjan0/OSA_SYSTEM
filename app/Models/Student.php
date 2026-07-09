<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Student extends Model
{
    use HasFactory;
    protected $fillable = [
        'student_no',
        'last_name',
        'first_name',
        'middle_name',
        'program',
        'year_level',
        'section',
        'contact_number',
        'adviser',
    ];

    protected $casts = [
        'evidence_attached' => 'boolean',
    ];

    public function violationRecords(): HasMany
    {
        return $this->hasMany(ViolationRecord::class);
    }

    public function sanctionMonitorings(): HasMany
    {
        return $this->hasMany(SanctionMonitoring::class);
    }
}
