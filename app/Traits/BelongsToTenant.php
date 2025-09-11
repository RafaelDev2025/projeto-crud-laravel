<?php

namespace App\Traits;

use Illuminate\Support\Facades\App;

trait BelongsToTenant
{
    public static function bootBelongsToTenant()
    {
        static::creating(function ($model) {
            if (App::bound('tenant_id')) {
                $model->tenant_id = App::get('tenant_id');
            }
        });
    }
}
