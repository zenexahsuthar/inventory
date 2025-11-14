<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;

class unAuthedUser
{
    public function handle(Request $request, Closure $next): Response
    {
       if(session::has('is_logged') &&  session::has('is_inventory_access') && session::get('is_inventory_access')==1)
        {
            return redirect(route('dashboard'));
        }
        else
        {
            return $next($request);
        }
    }
}