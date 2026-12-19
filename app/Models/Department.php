<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Department extends TenantModel
{
    use SoftDeletes;

    protected $table = 'departments';

    protected $fillable = ['name', 'code', 'description', 'status'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function practitionerSchedules(): HasMany
    {
        return $this->hasMany(PractitionerSchedule::class, 'department_id');
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class, 'department_id');
    }

    public function encounters(): HasMany
    {
        return $this->hasMany(Encounter::class, 'department_id');
    }

    public function wards(): HasMany
    {
        return $this->hasMany(Ward::class, 'department_id');
    }

    public function dischargeClearances(): HasMany
    {
        return $this->hasMany(DischargeClearance::class, 'department_id');
    }

    public function specialties(): HasMany
    {
        return $this->hasMany(Specialty::class, 'department_id');
    }

    public function userDepartmentAccess(): HasMany
    {
        return $this->hasMany(UserDepartmentAccess::class, 'department_id');
    }

    public function employeeAssignments(): HasMany
    {
        return $this->hasMany(EmployeeAssignment::class, 'department_id');
    }

    public function doctorAssignments(): HasMany
    {
        return $this->hasMany(DoctorAssignment::class, 'department_id');
    }
}
