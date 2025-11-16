<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // If there is NO session saying the admin is logged in

        if(!Session::get('is_admin_logged_in')){

            // Send the user to the admin login page
            
            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}
