<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NursingAssessment extends TenantModel
{
    protected $table = 'nursing_assessments';

    protected $fillable = ['admission_id', 'nurse_id', 'assessment', 'recorded_at'];

    protected function casts(): array
    {
        return [
            'recorded_at' => 'immutable_datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function admission(): BelongsTo
    {
        return $this->belongsTo(Admission::class, 'admission_id');
    }

    public function nurse(): BelongsTo
    {
        return $this->belongsTo(User::class, 'nurse_id');
    }
}
