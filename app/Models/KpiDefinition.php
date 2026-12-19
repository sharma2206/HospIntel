<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class KpiDefinition extends TenantModel
{
    use SoftDeletes;

    protected $table = 'kpi_definitions';

    protected $fillable = ['kpi_category_id', 'name', 'code', 'description', 'unit', 'aggregation_method', 'visualization_type', 'data_source_type', 'is_higher_better', 'status'];

    protected function casts(): array
    {
        return [
            'is_higher_better' => 'boolean',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function performanceTargets(): HasMany
    {
        return $this->hasMany(PerformanceTarget::class, 'kpi_definition_id');
    }

    public function dashboardWidgets(): HasMany
    {
        return $this->hasMany(DashboardWidget::class, 'kpi_definition_id');
    }
}
