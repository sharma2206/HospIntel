<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CorporateCompany extends TenantModel
{
    protected $table = 'corporate_companies';

    protected $fillable = ['code', 'name', 'status'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
