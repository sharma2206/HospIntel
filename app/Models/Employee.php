<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends TenantModel
{
    use SoftDeletes;

    protected $table = 'employees';

    protected $fillable = ['employee_code', 'first_name', 'last_name', 'work_email', 'phone', 'date_of_joining', 'date_of_leaving', 'employment_status'];

    protected function casts(): array
    {
        return [
            'date_of_joining' => 'immutable_date',
            'date_of_leaving' => 'immutable_date',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function employeeAssignments(): HasMany
    {
        return $this->hasMany(EmployeeAssignment::class, 'employee_id');
    }

    public function doctors(): HasMany
    {
        return $this->hasMany(Doctor::class, 'employee_id');
    }
}
