<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Doctor extends TenantModel
{
    use SoftDeletes;

    protected $table = 'doctors';

    protected $fillable = ['employee_id', 'doctor_code', 'registration_number', 'display_name', 'doctor_type', 'status'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function practitionerSchedules(): HasMany
    {
        return $this->hasMany(PractitionerSchedule::class, 'doctor_id');
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'doctor_id');
    }

    public function encounters(): HasMany
    {
        return $this->hasMany(Encounter::class, 'doctor_id');
    }

    public function surgicalCases(): HasMany
    {
        return $this->hasMany(SurgicalCase::class, 'doctor_id');
    }

    public function doctorSpecialties(): HasMany
    {
        return $this->hasMany(DoctorSpecialty::class, 'doctor_id');
    }

    public function doctorAssignments(): HasMany
    {
        return $this->hasMany(DoctorAssignment::class, 'doctor_id');
    }

    public function specialties(): BelongsToMany
    {
        return $this->belongsToMany(Specialty::class, 'doctor_specialties')->withPivot('tenant_id', 'is_primary');
    }
}
