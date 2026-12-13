<?php

namespace App\Http\Middleware;
use Auth;
use Closure;

class Permission
{
    /**
     * Handle an incoming request.
     *
     * Supports multiple permissions separated by comma (OR logic):
     *   middleware('permissions:View Orders,Manage Orders')
     * means: allow if user has EITHER "View Orders" OR "Manage Orders".
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string    $data   comma-separated permission keys
     */
    public function handle($request, Closure $next, $data)
    {
        if (Auth::guard('admin')->check()) {

            // Super-admin (id=1) always passes
            if (Auth::guard('admin')->user()->id == 1) {
                return $next($request);
            }

            // No role assigned
            if (Auth::guard('admin')->user()->role_id == 0) {
                return redirect()->route('back.dashboard')
                    ->with('success', "You don't have access to that section");
            }

            // Support multiple permissions (OR logic) — any one match grants access
            $permissions = array_map('trim', explode(',', $data));
            foreach ($permissions as $permission) {
                if (Auth::guard('admin')->user()->sectionCheck($permission)) {
                    return $next($request);
                }
            }
        }

        return redirect()->route('back.dashboard')
            ->with('success', "You don't have access to that section");
    }
}
