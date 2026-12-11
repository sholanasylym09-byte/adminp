<?php

namespace App\Providers;

use App\Models\User;
use App\Role;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::define('moderate', fn (User $user) => $user->role === Role::Moderator);
        Blade::directive('local', fn ($expression) => "<?php echo \\App\\Panel::date($expression); ?>");
    }
}
