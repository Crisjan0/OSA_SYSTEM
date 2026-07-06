<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ViolationRecord extends Model
{
    protected $fillable = [
        'case_no',
        'student_id',
        'date_reported',
        'date_of_incident',
        'reporting_personnel',
        'office',
        'violation_category',
        'violation_type',
        'specific_violation',
        'incident_details',
        'evidence_attached',
        'witness',
        'current_offense_number',
        'assigned_sanction',
        'hearing_schedule',
        'decision',
        'status',
    ];

    protected $casts = [
        'date_reported' => 'date',
        'date_of_incident' => 'date',
        'hearing_schedule' => 'date',
        'evidence_attached' => 'boolean',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
