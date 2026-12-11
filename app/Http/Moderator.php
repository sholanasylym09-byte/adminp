<?php

namespace App\Http;

use Illuminate\Support\Facades\Gate;

class Moderator
{
    public function handle($request, $next)
    {
        if (Gate::denies('moderate')) {
            return app(Controllers\SessionController::class)->destroy();
        }

        return $next($request);
    }
}
