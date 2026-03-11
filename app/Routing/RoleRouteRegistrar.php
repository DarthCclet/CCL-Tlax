<?php

namespace App\Routing;

use App\Http\Controllers\authUser\admin\DocumentController;
use App\Http\Controllers\authUser\admin\DocumentsListController;
use App\Http\Controllers\authUser\admin\DocumentsNewController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\authUser\admin\ProfileSettingsController;

class RoleRouteRegistrar
{
    protected $roles = [
        'admin' => [
            'prefix' => 'admin',
            'middleware' => 'administrador',
        ],
        'juridico' => [
            'prefix' => 'juridico',
            'middleware' => 'juridico',
        ],
        'notificador' => [
            'prefix' => 'notificador',
            'middleware' => 'notificador',
        ],
        'contador' => [
            'prefix' => 'contador',
            'middleware' => 'contador',
        ],
        // Agrega más roles que compartan rutas
    ];

    public function register()
    {
        foreach ($this->roles as $config) {
            $this->registerRoleRoutes($config);
        }
    }

    protected function registerRoleRoutes($config)
    {
        Route::prefix($config['prefix'])
            ->middleware(['auth', "role:{$config['middleware']}"])
            ->group(function () use ($config) {
                $this->registerSharedRoutes($config['prefix']);
            });
    }

    protected function registerSharedRoutes($prefix)
    {
        // Any user profile routes
        Route::get('/profile', [ProfileSettingsController::class, 'index'])
            ->name("{$prefix}-profile");

        // Profile Update Routes
        Route::post('/profile/update', [ProfileSettingsController::class, 'updateProfile'])
            ->name("{$prefix}-profile-update");

        Route::post('/profile/update-password', [ProfileSettingsController::class, 'updatePassword'])
            ->name("{$prefix}-profile-update-password");

        // Documents Shared Routes for any role
        Route::controller(DocumentController::class)->group(function () use ($prefix) {
            // views
            Route::get('/documents', 'index')->name("{$prefix}-documents");
            Route::get('/documents/new', 'create')->name("{$prefix}-documents-new");

            // AJAX
            Route::post('/documents/store', 'store')->name("{$prefix}-documents-store");
            Route::get('/documents/{id}', 'show')->name("{$prefix}-documents-show");
            Route::post('/documents/{id}/update', 'update')->name("{$prefix}-documents-update");
            Route::delete('/documents/{id}', 'destroy')->name("{$prefix}-documents-destroy");
            Route::get('/documents/{id}/download', 'download')->name("{$prefix}-documents-download");

            // Helpers
            Route::get('/api/categorias', 'getCategorias')->name("{$prefix}-api-categorias");
        });

        // Agrega más rutas compartidas
    }
}