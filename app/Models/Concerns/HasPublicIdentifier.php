<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasPublicIdentifier
{
    protected static function bootHasPublicIdentifier(): void
    {
        static::creating(function ($model): void {
            $model->public_id ??= (string) Str::ulid();
        });
    }

    public function getRouteKeyName(): string
    {
        return 'public_id';
    }
}
