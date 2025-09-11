<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;

class SetTenant
{
    public function handle($request, Closure $next)
    {
        $usuario = Auth::user();

        if ($usuario) {
            App::instance('tenant_id', $usuario->id);
        }

        return $next($request);
    }
}
