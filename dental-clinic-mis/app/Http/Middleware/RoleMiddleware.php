<?php
namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{

    public function handle(Request $request, Closure $next, $roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        /** @var User $user */
        $user = Auth::user();

        // Parse roles string into array
        $rolesArray = explode(',', $roles);

        \Illuminate\Support\Facades\Log::info('RoleMiddleware check', [
            'user_id' => $user->id,
            'user_role' => $user->role,
            'required_roles' => $rolesArray,
            'route' => $request->route() ? $request->route()->getName() : 'unknown',
        ]);

        // Admin has access to everything
        if ($user->hasRole('admin') || $user->role === 'admin') {
            return $next($request);
        }

        // Special handling for doctors - allow if user has doctor role in any form
        if (in_array('doctor', $rolesArray)) {
            if ($user->role === 'doctor' || $user->hasRole('doctor') || str_contains($user->email ?? '', 'doctor')) {
                return $next($request);
            }
        }

        // TEMPORARY: Allow all authenticated users access to appointments and treatments for testing
        if ($request->route()) {
            $routeName = $request->route()->getName() ?? '';
            if (str_contains($routeName, 'appointments') || str_contains($routeName, 'treatments')) {
                return $next($request);
            }
        }

        foreach ($rolesArray as $role) {
            if ($user->role === $role || $user->hasRole($role)) {
                return $next($request);
            }
        }

        abort(403, 'تاسو د دې پاڼې لیدلو اجازه نلرئ.');
    }
}