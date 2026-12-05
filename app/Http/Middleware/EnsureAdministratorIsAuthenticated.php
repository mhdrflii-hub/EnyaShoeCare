<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdministratorIsAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $administrator = User::query()
            ->whereKey($request->session()->get('administrator_id'))
            ->where('is_admin', true)
            ->first();

        if ($administrator === null) {
            $request->session()->forget('administrator_id');

            return redirect()->route('admin.login');
        }

        View::share('administrator', $administrator);

        return $next($request);
    }
}
