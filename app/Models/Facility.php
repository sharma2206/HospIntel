<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Facility extends TenantModel
{
    use SoftDeletes;

    protected $table = 'facilities';

    protected $fillable = ['organization_id', 'organizational_unit_id', 'name', 'code', 'facility_type', 'phone', 'email', 'address_line_1', 'address_line_2', 'city', 'state', 'postal_code', 'country_code', 'timezone', 'status'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }

    public function organizationalUnit(): BelongsTo
    {
        return $this->belongsTo(OrganizationalUnit::class, 'organizational_unit_id');
    }

    public function buildings(): HasMany
    {
        return $this->hasMany(Building::class, 'facility_id');
    }

    public function numberSequences(): HasMany
    {
        return $this->hasMany(NumberSequence::class, 'facility_id');
    }

    public function approvalRequests(): HasMany
    {
        return $this->hasMany(ApprovalRequest::class, 'facility_id');
    }

    public function userFacilities(): HasMany
    {
        return $this->hasMany(UserFacility::class, 'facility_id');
    }

    public function practitionerSchedules(): HasMany
    {
        return $this->hasMany(PractitionerSchedule::class, 'facility_id');
    }

    public function patients(): HasMany
    {
        return $this->hasMany(Patient::class, 'facility_id');
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'facility_id');
    }

    public function queueTokens(): HasMany
    {
        return $this->hasMany(QueueToken::class, 'facility_id');
    }

    public function encounters(): HasMany
    {
        return $this->hasMany(Encounter::class, 'facility_id');
    }

    public function wards(): HasMany
    {
        return $this->hasMany(Ward::class, 'facility_id');
    }

    public function admissions(): HasMany
    {
        return $this->hasMany(Admission::class, 'facility_id');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'facility_id');
    }

    public function patientAdvances(): HasMany
    {
        return $this->hasMany(PatientAdvance::class, 'facility_id');
    }

    public function cashierSessions(): HasMany
    {
        return $this->hasMany(CashierSession::class, 'facility_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'facility_id');
    }

    public function financialLedgerEntries(): HasMany
    {
        return $this->hasMany(FinancialLedgerEntry::class, 'facility_id');
    }

    public function stores(): HasMany
    {
        return $this->hasMany(Store::class, 'facility_id');
    }

    public function medicationIndents(): HasMany
    {
        return $this->hasMany(MedicationIndent::class, 'facility_id');
    }

    public function purchaseRequests(): HasMany
    {
        return $this->hasMany(PurchaseRequest::class, 'facility_id');
    }

    public function purchaseOrders(): HasMany
    {
        return $this->hasMany(PurchaseOrder::class, 'facility_id');
    }

    public function radiologyModalities(): HasMany
    {
        return $this->hasMany(RadiologyModality::class, 'facility_id');
    }

    public function operationTheatres(): HasMany
    {
        return $this->hasMany(OperationTheatre::class, 'facility_id');
    }
}
