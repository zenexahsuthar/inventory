<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;

class authedUser
{
    public function handle(Request $request, Closure $next): Response
    {
        if(session::has('is_logged') &&  session::has('is_inventory_access') && session::get('is_inventory_access')==1)
            {
            define("USER_ID",session::get('user_id'));
            define("USER_EMAIL",session::get('user_email'));
            define("USER_NAME",session::get('user_name'));
            define("USERNAME",session::get('username'));
            define("ACCESS_TYPE",session::get('inventory_access_type'));
            return $next($request);
        }
        else
        {
            return redirect(route('auth'));
        }
    }
}