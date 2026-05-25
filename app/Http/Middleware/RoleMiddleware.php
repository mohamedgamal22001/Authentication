<?php

namespace App\Http\Middleware;

use App\Models\Role;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{

    public function handle(Request $request, Closure $next,Role $role): Response
    {
        if(!Auth::user()->roles()->contains('name',$role)) abort(403,'UnAuthorized action');
        return $next($request);
    }
}
