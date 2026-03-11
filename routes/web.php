<?php

use App\Http\Controllers\authUser\admin\ActivitiesController;
use App\Http\Controllers\authUser\admin\AnnouncementOnPublicController;
use App\Http\Controllers\authUser\admin\CategoriesActivitiesController;
use App\Http\Controllers\authUser\admin\HomeAdminController;
use App\Http\Controllers\authUser\admin\RoleListController;
use App\Http\Controllers\authUser\admin\SectionsDocsController;
use App\Http\Controllers\authUser\admin\UsersListAdminController;
use App\Http\Controllers\authUser\juridico\HomeJuridicoController;
use App\Http\Controllers\public\LawsController;
use App\Http\Controllers\public\loginController;
use App\Http\Controllers\pulic\PublicActivitiesController;
use App\Routing\RoleRouteRegistrar;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// ------------------ Rutas públicas actuales ------------------
Route::view('/', 'Client.pages.index')->name('client.index');
Route::view('/inicio', 'Client.pages.index')->name('Inicio'); // Ruta alternativa para "Inicio" porque se utiliza en todo el back de LogIn
Route::view('/nosotros', 'Client.pages.aboutUs')->name('client.aboutUs');
Route::view('/contacto', 'Client.pages.contact')->name('client.contact');
// Rutas de servicios externos
Route::view('/asesorias', 'Client.pages.external.advice')->name('client.advice');
Route::view('/convenios', 'Client.pages.external.agreements')->name('client.agreements');
Route::view('/orientacion', 'Client.pages.external.orientation')->name('client.orientation');
Route::view('/junta-de-gobierno', 'Client.pages.external.board')->name('client.board');

// Rutas de autenticación
Route::get('/Inicio-sesion', [loginController::class, 'index'])->name('Inicio-Sesion');
Route::post('/login', [loginController::class, 'login'])->name('login');
Route::post('/logout', [loginController::class, 'logout'])->name('logout');

// Rutas para términos y condiciones
Route::post('/accept-terms', [loginController::class, 'acceptTerms'])->name('accept-terms');
Route::get('/check-terms', [loginController::class, 'checkTerms'])->name('check-terms');

// Paginas de actividades
Route::get('/actividades', [PublicActivitiesController::class, 'index'])->name('client.activities');
Route::get('/actividades/load-more', [PublicActivitiesController::class, 'loadMore'])->name('client.activities.loadMore');

// Paginas de transparencia
Route::get('/legales', [LawsController::class, 'index'])->name('client.legal');
Route::get('/legales/categorias/{parentId?}', [LawsController::class, 'getArbolCategorias'])->name('client.legales.categorias');
Route::get('/legales/documentos/{categoriaId}', [LawsController::class, 'getDocumentos'])->name('client.legales.documentos');
Route::get('/legales/documento/{documentoId}', [LawsController::class, 'getDocumento'])->name('client.legales.documento');

//Rutas para descargar y mostrar docuemntos
Route::get('/drive/view/{filename}', [LawsController::class, 'view'])
    ->where('filename', '.*')
    ->name('drive.view'); // <-- Nombre 'drive.view'

Route::get('/drive/download/{filename}', [LawsController::class, 'download'])
    ->where('filename', '.*')
    ->name('drive.download');

// ---------------------Rutas autenticadas -------------------------
// Rutas protegidas con autenticación y rol de Administrador
Route::prefix('admin')->middleware(['auth', 'role:administrador'])->group(function () {
    Route::get('/index', [HomeAdminController::class, 'index'])->name('admin-index');

    // Rutas para usuarios
    Route::get('/users', [UsersListAdminController::class, 'index'])->name('admin-users');
    Route::prefix('users')->group(function () {
        Route::get('/get-all', [UsersListAdminController::class, 'getUsers'])->name('admin-users-get-all');
        Route::get('/show/{id}', [UsersListAdminController::class, 'show'])->name('admin-users-show');
        Route::post('/store', [UsersListAdminController::class, 'store'])->name('admin-users-store');
        Route::post('/update/{id}', [UsersListAdminController::class, 'update'])->name('admin-users-update');
        Route::delete('/destroy/{id}', [UsersListAdminController::class, 'destroy'])->name('admin-users-destroy');
        Route::patch('/toggle-status/{id}', [UsersListAdminController::class, 'toggleStatus'])->name('admin-users-toggle-status');
    });

    // Rutas para secciones o categorias de documentos
    Route::get('/sections', [SectionsDocsController::class, 'index'])->name('admin-sections');
    Route::prefix('sections')->group(function () {
        Route::get('/get-all', [SectionsDocsController::class, 'getCategorias'])->name('admin-sections-get-all');
        Route::get('/get-select', [SectionsDocsController::class, 'getCategoriasSelect'])->name('admin-sections-get-select');
        Route::get('/show/{id}', [SectionsDocsController::class, 'show'])->name('admin-sections-show');
        Route::post('/store', [SectionsDocsController::class, 'store'])->name('admin-sections-store');
        Route::put('/update/{id}', [SectionsDocsController::class, 'update'])->name('admin-sections-update');
        Route::delete('/destroy/{id}', [SectionsDocsController::class, 'destroy'])->name('admin-sections-destroy');
    });

    // Rutas para roles
    Route::get('/roles', [RoleListController::class, 'index'])->name('admin-roles');
    Route::prefix('roles')->group(function () {
        Route::get('/get-all', [RoleListController::class, 'getRoles'])->name('admin-roles-get-all');
        Route::get('/show/{id}', [RoleListController::class, 'show'])->name('admin-roles-show');
        Route::get('/categorias', [RoleListController::class, 'getCategorias'])->name('admin-roles-categorias');
        Route::put('/update/{id}', [RoleListController::class, 'update'])->name('admin-roles-update');
    });

    // Rutas para anuncios en la página pública
    Route::get('/public-announcements', [AnnouncementOnPublicController::class, 'index'])->name('admin-announcements-public');
    Route::prefix('public-announcements')->group(function () {
        Route::get('/get-events', [AnnouncementOnPublicController::class, 'getEvents'])->name('admin-announcements-get-events');
        Route::post('/store', [AnnouncementOnPublicController::class, 'store'])->name('admin-announcements-store');
        Route::put('/update/{id}', [AnnouncementOnPublicController::class, 'update'])->name('admin-announcements-update');
        Route::delete('/destroy/{id}', [AnnouncementOnPublicController::class, 'destroy'])->name('admin-announcements-destroy');
    });

    // Rutas para actividades
    Route::get('/actividades', [ActivitiesController::class, 'index'])->name('admin-activities');
    Route::prefix('actividades')->group(function () {
        Route::get('/get-all', [ActivitiesController::class, 'getActividades'])->name('admin-activities-get-all');
        Route::get('/show/{id}', [ActivitiesController::class, 'show'])->name('admin-activities-show');
        Route::post('/store', [ActivitiesController::class, 'store'])->name('admin-activities-store');
        Route::post('/update/{id}', [ActivitiesController::class, 'update'])->name('admin-activities-update');
        Route::delete('/destroy/{id}', [ActivitiesController::class, 'destroy'])->name('admin-activities-destroy');
        Route::patch('/toggle-status/{id}', [ActivitiesController::class, 'toggleStatus'])->name('admin-activities-toggle-status');
    });

    // Rutas para categorías de actividades
    Route::prefix('actividades/categorias')->group(function () {
        Route::get('/get-all', [CategoriesActivitiesController::class, 'getCategorias'])->name('admin-activities-categories-get-all');
        Route::get('/get-select', [CategoriesActivitiesController::class, 'getCategoriasSelect'])->name('admin-activities-categories-get-select');
        Route::get('/show/{id}', [CategoriesActivitiesController::class, 'show'])->name('admin-activities-categories-show');
        Route::post('/store', [CategoriesActivitiesController::class, 'store'])->name('admin-activities-categories-store');
        Route::put('/update/{id}', [CategoriesActivitiesController::class, 'update'])->name('admin-activities-categories-update');
        Route::delete('/destroy/{id}', [CategoriesActivitiesController::class, 'destroy'])->name('admin-activities-categories-destroy');
    });
});

// Rutas para juridico
Route::prefix('juridico')->middleware(['auth', 'role:juridico'])->group(function () {
    //rutas no compartidas
});

// Rutas accesibles para múltiples roles:
(new RoleRouteRegistrar())->register();

// ------------------- Rutas funcionales para consultas públicas ------------------------
// Ruta pública para obtener anuncios activos
Route::get('/api/active-announcements', [AnnouncementOnPublicController::class, 'getActiveAnnouncements'])->name('public-announcements-active');

/* -------------------------Rutas de prueba Google Drive con OAuth2 y Laravel Storage -------------------------
// Probar conexión con OAuth2
Route::get('/test-google-oauth', function () {
    try {
        $client = new \Google\Client();
        $client->setClientId(env('GOOGLE_DRIVE_CLIENT_ID'));
        $client->setClientSecret(env('GOOGLE_DRIVE_CLIENT_SECRET'));
        $client->addScope(\Google\Service\Drive::DRIVE);

        // Usar refresh token
        $client->refreshToken(env('GOOGLE_DRIVE_REFRESH_TOKEN'));

        $service = new \Google\Service\Drive($client);
        $folderId = env('GOOGLE_DRIVE_FOLDER_ID');

        // Listar archivos
        $results = $service->files->listFiles([
            'q' => "'{$folderId}' in parents and trashed=false",
            'pageSize' => 10,
            'fields' => 'files(id, name, mimeType, createdTime)'
        ]);

        $files = [];
        foreach ($results->getFiles() as $file) {
            $files[] = [
                'id' => $file->getId(),
                'name' => $file->getName(),
                'mimeType' => $file->getMimeType(),
                'created' => $file->getCreatedTime()
            ];
        }

        // Crear archivo de prueba
        $fileMetadata = new \Google\Service\Drive\DriveFile([
            'name' => 'test-oauth-' . time() . '.txt',
            'parents' => [$folderId]
        ]);

        $content = 'Prueba con OAuth2 desde Laravel - ' . now();

        $createdFile = $service->files->create($fileMetadata, [
            'data' => $content,
            'mimeType' => 'text/plain',
            'uploadType' => 'multipart',
            'fields' => 'id, name, webViewLink'
        ]);

        return response()->json([
            'success' => true,
            'mensaje' => 'Conexión OAuth2 con Google Drive EXITOSA',
            'archivos_existentes' => $files,
            'archivo_creado' => [
                'id' => $createdFile->getId(),
                'name' => $createdFile->getName(),
                'link' => $createdFile->getWebViewLink()
            ]
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ], 500);
    }
});

// Prueba Storage de Laravel
Route::get('/test-storage-google', function () {
    try {
        Storage::disk('google')->put('test-laravel-' . time() . '.txt', 'Prueba desde Laravel Storage - ' . now());

        $files = Storage::disk('google')->files();

        return response()->json([
            'success' => true,
            'mensaje' => 'Laravel Storage con Google Drive funciona',
            'archivos' => $files
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ], 500);
    }
});
*/

/*-------------------Rutas de obtencion de tokens -------------------------
// Autorización OAuth2
Route::get('/google/auth', function () {
    $client = new \Google\Client();
    $client->setClientId(env('GOOGLE_DRIVE_CLIENT_ID'));
    $client->setClientSecret(env('GOOGLE_DRIVE_CLIENT_SECRET'));
    $client->setRedirectUri(url('/google/callback'));
    $client->setAccessType('offline');
    $client->setPrompt('consent');
    $client->addScope(\Google\Service\Drive::DRIVE);

    $authUrl = $client->createAuthUrl();
    return redirect($authUrl);
});

// Callback para obtener refresh_token
Route::get('/google/callback', function () {
    $client = new \Google\Client();
    $client->setClientId(env('GOOGLE_DRIVE_CLIENT_ID'));
    $client->setClientSecret(env('GOOGLE_DRIVE_CLIENT_SECRET'));
    $client->setRedirectUri(url('/google/callback'));
    $client->setAccessType('offline');
    $client->addScope(\Google\Service\Drive::DRIVE);

    if (request()->has('code')) {
        $token = $client->fetchAccessTokenWithAuthCode(request('code'));

        if (isset($token['error'])) {
            return response()->json([
                'error' => 'Error al obtener token',
                'details' => $token
            ], 500);
        }

        $refreshToken = $token['refresh_token'] ?? null;

        return response()->json([
            'success' => true,
            'mensaje' => 'Autorización exitosa',
            'instrucciones' => 'Copiar .env como GOOGLE_DRIVE_REFRESH_TOKEN',
            'refresh_token' => $refreshToken,
            'access_token' => $token['access_token'] ?? null,
            'expires_in' => $token['expires_in'] ?? null,
        ]);
    }

    return response()->json(['error' => 'No se recibió código de autorización'], 400);
});
*/
