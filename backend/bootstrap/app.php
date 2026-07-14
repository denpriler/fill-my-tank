<?php

use App\Http\Middleware\SetPermissionsCompany;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Routing\Middleware\SubstituteBindings;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Allows the Nuxt SPA to authenticate via session cookies while API
        // tokens remain available for third-party/mobile consumers.
        $middleware->statefulApi();

        // Scope Spatie Permission's team resolution to the user's active
        // company on every request; must run before SubstituteBindings so
        // route-model-bound relations are already resolved under the
        // correct tenant scope.
        $middleware->web(append: [SetPermissionsCompany::class]);
        $middleware->api(append: [SetPermissionsCompany::class]);
        $middleware->prependToPriorityList(
            before: SubstituteBindings::class,
            prepend: SetPermissionsCompany::class,
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
