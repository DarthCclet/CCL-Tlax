<?php

namespace App\Providers;

use App\Models\User;
use App\View\Composers\RolePrefixComposer;
use Illuminate\Support\ServiceProvider;
use View;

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
        View::composer('*', RolePrefixComposer::class);

        User::resolveRelationUsing('role', function ($userModel) {
            return $userModel->belongsTo(\App\Models\Role::class, 'role_id');
        });
    }
}
