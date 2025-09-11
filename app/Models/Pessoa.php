<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToTenant;
use App\Scopes\TenantScope;

class Pessoa extends Model
{
    use HasFactory, BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'nome',
        'idade',
        'sexo',
        'cidade',
        'estado',
        'cor',
        'cpf',
        'rg',
        'altura',
        'peso',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new TenantScope);
    }
}
