<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('manage-users', function (User $user) {
            $slug = DB::table('roles')->where('id', $user->role_id)->value('slug');
            return in_array($slug, ['superadmin', 'admin'], true);
        });

        Gate::define('manage-roles', function (User $user) {
            $slug = DB::table('roles')->where('id', $user->role_id)->value('slug');
            return in_array($slug, ['superadmin', 'admin'], true);
        });
    }
}
