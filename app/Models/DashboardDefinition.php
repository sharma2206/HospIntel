<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class DashboardDefinition extends TenantModel
{
    use SoftDeletes;

    protected $table = 'dashboard_definitions';

    protected $fillable = ['created_by', 'name', 'slug', 'dashboard_type', 'visibility', 'is_default', 'status'];

    protected function casts(): array
    {
        return [
            'is_default' => 'boolean',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function dashboardWidgets(): HasMany
    {
        return $this->hasMany(DashboardWidget::class, 'dashboard_definition_id');
    }
}
