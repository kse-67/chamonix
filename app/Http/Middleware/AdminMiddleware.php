<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Если не админ — блокируем
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'У вас нет доступа к этой странице.');
        }
        return $next($request);
    }
}