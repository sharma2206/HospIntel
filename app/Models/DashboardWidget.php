<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DashboardWidget extends TenantModel
{
    protected $table = 'dashboard_widgets';

    protected $fillable = ['dashboard_definition_id', 'kpi_definition_id', 'widget_type', 'title', 'configuration', 'position_x', 'position_y', 'width', 'height', 'is_visible'];

    protected function casts(): array
    {
        return [
            'configuration' => 'array',
            'is_visible' => 'boolean',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function dashboardDefinition(): BelongsTo
    {
        return $this->belongsTo(DashboardDefinition::class, 'dashboard_definition_id');
    }

    public function kpiDefinition(): BelongsTo
    {
        return $this->belongsTo(KpiDefinition::class, 'kpi_definition_id');
    }
}
