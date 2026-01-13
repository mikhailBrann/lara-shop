<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Filament\Facades\Filament;
use Illuminate\Auth\AuthenticationException;

class CheckUserPanelPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Filament::auth()->user();
        $roleArr = ["admin"];

        if($user != null && !in_array($user->role, $roleArr)) {
            return redirect('/')
                ->withErrors(
                    [
                        'auth' => 'This user with the current role is denied access.'
                    ]
            )->setStatusCode(403);
        }
        
        return $next($request);
    }
}
