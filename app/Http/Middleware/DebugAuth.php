<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class DebugAuth
{
    public function handle($request, Closure $next, $guard)
    {
        Log::info("DebugAuth running for guard: $guard");
        $check = Auth::guard($guard)->check();
        Log::info("DebugAuth check result: " . ($check ? 'TRUE' : 'FALSE'));
        if (!$check) {
            return redirect('/login');
        }
        return $next($request);
    }
}
