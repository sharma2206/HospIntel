<?php

namespace App\Models;

use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Builder;
use LogicException;

abstract class TenantModel extends PublicModel
{
    protected static function boot(): void
    {
        parent::boot();

        static::addGlobalScope('tenant', function (Builder $builder): void {
            $tenantId = app(TenantContext::class)->id();

            if ($tenantId === null) {
                $builder->whereRaw('1 = 0');

                return;
            }

            $builder->where($builder->getModel()->qualifyColumn('tenant_id'), $tenantId);
        });

        static::saving(function (self $model): void {
            $tenantId = app(TenantContext::class)->id();
            if ($tenantId === null
                || ($model->tenant_id !== null && (int) $model->tenant_id !== $tenantId)
                || ($model->exists && (int) $model->getRawOriginal('tenant_id') !== $tenantId)) {
                throw new LogicException('A matching tenant context is required.');
            }

            $model->tenant_id = $tenantId;
        });

        static::deleting(function (self $model): void {
            if (app(TenantContext::class)->id() !== (int) $model->getRawOriginal('tenant_id')) {
                throw new LogicException('A matching tenant context is required.');
            }
        });
    }

    public function scopeForFacility(Builder $query, int $facilityId): Builder
    {
        return $query->where($this->qualifyColumn('facility_id'), $facilityId);
    }
}
