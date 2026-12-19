<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProcedureCode extends TenantModel
{
    protected $table = 'procedure_codes';

    protected $fillable = ['system', 'code', 'description'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
