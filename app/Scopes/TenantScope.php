<?php

namespace App\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\App;

class TenantScope implements Scope
{
    public function apply(Builder $builder, Model $model)
    {
        if (App::bound('tenant_id')) {
            $builder->where($model->getTable() . '.tenant_id', App::get('tenant_id'));
        }
    }
}
