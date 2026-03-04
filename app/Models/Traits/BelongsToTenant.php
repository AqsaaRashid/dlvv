<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

trait BelongsToTenant
{
    protected static function bootBelongsToTenant(): void
    {
        static::creating(function ($model) {
            if (Auth::check() && !$model->tenant_id) {
                $model->tenant_id = Auth::user()->tenant_id;
            }
        });

        static::addGlobalScope('tenant', function (Builder $builder) {
            if (!Auth::check()) return;

            $user = Auth::user();
            if ($user->isSuperAdmin()) return;

            $builder->where($builder->getModel()->getTable() . '.tenant_id', $user->tenant_id);
        });
    }
}