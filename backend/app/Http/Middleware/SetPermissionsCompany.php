<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Scopes Spatie Permission's "team" resolution to the authenticated user's
 * currently active company (`users.current_company_id`), so that
 * `$user->hasRole()` / `$user->can()` are evaluated within that tenant.
 *
 * Must run after the authentication guard has resolved the user and before
 * `SubstituteBindings`, so route-model-bound relations already see the
 * correct team scope.
 *
 * @see https://spatie.be/docs/laravel-permission/basic-usage/teams-permissions
 */
class SetPermissionsCompany
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        /** @var User|null $user */
        $user = $request->user();

        if ($user !== null) {
            setPermissionsTeamId($user->current_company_id);

            // Drop cached role/permission relations loaded under a
            // previously active team id (e.g. a stale queued job or a
            // company switch earlier in the same request lifecycle).
            $user->unsetRelation('roles')->unsetRelation('permissions');
        }

        return $next($request);
    }
}
