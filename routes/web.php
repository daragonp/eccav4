<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\RoleController;
use Illuminate\Support\Facades\Redirect;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ApiClientController;
use App\Http\Controllers\BischoolController;
use App\Http\Controllers\RutasController;
use App\Http\Controllers\VerseController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\DonateController;
use App\Http\Controllers\AdminDonationController;
use App\Http\Controllers\PodcastController;
use App\Http\Controllers\WorshipController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\LibraryCategoryController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\ScheduleOverrideController;
use App\Http\Controllers\HomeContentController;
use App\Http\Controllers\BibleController;
use App\Http\Controllers\UserBibleVerseController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\PrivacyController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\LiveController;
use App\Http\Controllers\Admin\LiveSettingController;
use App\Http\Controllers\Admin\SpecialEventController;
use App\Http\Controllers\SpecialEventPublicController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\IndexNowController;


require __DIR__ . '/auth.php';

Route::group(['middleware' => ['auth', 'admin']], function () {

    //Rutas para administrador:
    Route::get('/dashboard', [AdminController::class, 'index']);
    Route::get('/api/now-playing', [AdminController::class, 'nowPlaying'])->name('api.now.playing');
    Route::get('/profile', [AdminController::class, 'profile']);
    Route::put('/profile', [AdminController::class, 'updateProfile'])->name('profile.update');
    Route::get('/admin/edit-modal/{type}/{id}', [AdminController::class, 'getEditModal'])->name('admin.edit-modal');

    //Rutas para administrador: Programación

    // ===================================================================
    // RUTAS PARA ADMINISTRADOR: PROGRAMACIÓN DE RADIO
    // ===================================================================

    // Programación regular
    Route::get('/show-schedule', [ScheduleController::class, 'show'])->middleware('panel.can:view-schedules')->name('schedule.index');
    Route::post('/addschedule', [ScheduleController::class, 'store'])->middleware('panel.can:create-schedules')->name('schedule.store');
    Route::get('/view-schedule/{id}', [ScheduleController::class, 'view'])->middleware('panel.can:view-schedules')->name('schedule.view');
    Route::post('/update-schedule/{id}', [ScheduleController::class, 'edit'])->middleware('panel.can:edit-schedules')->name('schedule.update');
    Route::post('/delete-schedule/{id}', [ScheduleController::class, 'delete'])->middleware('panel.can:deactivate-schedules')->name('schedule.softDelete');
    Route::post('/activate-schedule/{id}', [ScheduleController::class, 'activate'])->middleware('panel.can:activate-schedules')->name('schedule.activate');
    Route::delete('/realdelete-schedule/{id}', [ScheduleController::class, 'destroy'])->middleware('panel.can:delete-schedules')->name('schedule.destroy');

    // Importación CSV
    Route::get('/import-schedule', function () {
        return view('admin.schedule.import-schedule');
    })->middleware('panel.can:create-schedules')->name('schedule.import.view');
    Route::post('/import-schedule-csv', [ScheduleController::class, 'importFromCSV'])->middleware('panel.can:create-schedules')->name('schedule.import');

    // API para obtener programa actual (para reproductor web)
    Route::get('/api/current-program', [ScheduleController::class, 'getCurrentProgram'])->name('api.current.program');
    Route::get('/api/schedule/day/{day}', [ScheduleController::class, 'getDaySchedule'])->name('api.day.schedule');

    // ===================================================================
    // RUTAS PARA DÍAS FESTIVOS Y PROGRAMACIÓN ESPECIAL
    // ===================================================================
Route::get('/holiday-schedule', [ScheduleOverrideController::class, 'index'])->middleware('panel.can:view-schedules')->name('override.index');
Route::post('/add-override', [ScheduleOverrideController::class, 'store'])->middleware('panel.can:create-schedules')->name('override.store');
Route::post('/update-override/{id}', [ScheduleOverrideController::class, 'update'])->middleware('panel.can:edit-schedules')->name('override.update');
Route::post('/duplicate-override/{id}', [ScheduleOverrideController::class, 'duplicate'])->middleware('panel.can:create-schedules')->name('override.duplicate');
Route::post('/toggle-override/{id}', [ScheduleOverrideController::class, 'toggleActive'])->middleware('panel.can:edit-schedules')->name('override.toggle');
Route::delete('/delete-override/{id}', [ScheduleOverrideController::class, 'destroy'])->middleware('panel.can:delete-schedules')->name('override.destroy');


    // API para obtener programación considerando overrides
    Route::get('/api/schedule/date/{date}', [ScheduleOverrideController::class, 'getScheduleForDate'])->name('api.date.schedule');

    //Rutas para administrador: Culto dominical
Route::get('/show-worship', [WorshipController::class, 'show'])->middleware('panel.can:view-worships');
Route::post('/addworship', [WorshipController::class, 'store'])->middleware('panel.can:create-worships');
Route::get('/view-worship/{id}', [WorshipController::class, 'view'])->middleware('panel.can:view-worships');
Route::post('update-worship/{id}', [WorshipController::class, 'edit'])->middleware('panel.can:edit-worships');
Route::post('/delete-worship/{id}', [WorshipController::class, 'destroy'])->middleware('panel.can:deactivate-worships');      // Soft delete
Route::post('/activate-worship/{id}', [WorshipController::class, 'activate'])->middleware('panel.can:activate-worships');   // Activar
Route::delete('/realdelete-worship/{id}', [WorshipController::class, 'delete'])->middleware('panel.can:delete-worships'); // Eliminación permanente
Route::get('/reprocess-worship-ai/{id}', [WorshipController::class, 'reprocessWithAI'])->middleware('panel.can:edit-worships');

    //Rutas para administrador: Culto en Vivo (transmisión dominical)
    Route::get('/show-live', [LiveSettingController::class, 'show'])->middleware('panel.can:manage-live')->name('live.admin.show');
    Route::post('/update-live', [LiveSettingController::class, 'update'])->middleware('panel.can:manage-live')->name('live.admin.update');
    Route::post('/toggle-live', [LiveSettingController::class, 'toggleLive'])->middleware('panel.can:manage-live')->name('live.admin.toggle');
    Route::post('/archive-live', [LiveSettingController::class, 'archive'])->middleware('panel.can:manage-live')->name('live.admin.archive');


    //Rutas para administrador: Biblioteca
    Route::get('/show-library', [LibraryController::class, 'show'])->middleware('panel.can:view-library');
    Route::post('/addlibrary', [LibraryController::class, 'store'])->middleware('panel.can:create-library');
    Route::get('/view-library/{id}', [LibraryController::class, 'view'])->middleware('panel.can:view-library');
    Route::post('/update-library/{id}', [LibraryController::class, 'edit'])->middleware('panel.can:edit-library');         // PERSISTE (modal universal)
    Route::post('/toggle-library/{id}', [LibraryController::class, 'toggleActive'])->middleware('panel.can:edit-library');  // publicar/despublicar sin eliminar
    Route::post('/delete-library/{id}', [LibraryController::class, 'destroy'])->middleware('panel.can:delete-library');       // soft delete
    Route::post('/activate-library/{id}', [LibraryController::class, 'activate'])->middleware('panel.can:edit-library');    // restore()
    Route::delete('/realdelete-library/{id}', [LibraryController::class, 'delete'])->middleware('panel.can:delete-library');  // hard delete + archivos

    // CRUD mínimo de categorías de biblioteca
    Route::get('/show-library-categories', [LibraryCategoryController::class, 'show'])->middleware('panel.can:view-library');
    Route::post('/addlibrary-category', [LibraryCategoryController::class, 'store'])->middleware('panel.can:create-library');
    Route::post('/update-library-category/{id}', [LibraryCategoryController::class, 'edit'])->middleware('panel.can:edit-library');
    Route::post('/delete-library-category/{id}', [LibraryCategoryController::class, 'destroy'])->middleware('panel.can:delete-library');


    //Rutas para administrador: Versículo
    Route::get('/show-quote', [VerseController::class, 'show'])->middleware('panel.can:view-verses');
    Route::post('/addverse', [VerseController::class, 'store'])->middleware('panel.can:create-verses');
    Route::get('/view-quote/{id}', [VerseController::class, 'view'])->middleware('panel.can:view-verses');
    Route::post('/update-quote/{id}', [VerseController::class, 'edit'])->middleware('panel.can:edit-verses');
    Route::post('/delete-quote/{id}', [VerseController::class, 'destroy'])->middleware('panel.can:deactivate-verses');
    Route::post('/activate-quote/{id}', [VerseController::class, 'activate'])->middleware('panel.can:activate-verses');
    Route::delete('/realdelete-quote/{id}', [VerseController::class, 'delete'])->middleware('panel.can:delete-verses');


    //Rutas para administrador: Banner
    Route::get('/show-slider', [BannerController::class, 'show'])->middleware('panel.can:view-sliders');
    Route::post('/addslider', [BannerController::class, 'store'])->middleware('panel.can:create-sliders');
    Route::get('/view-slider/{id}', [BannerController::class, 'view'])->middleware('panel.can:view-sliders');
    Route::post('/update-slider/{id}', [BannerController::class, 'edit'])->middleware('panel.can:edit-sliders');
    Route::post('/delete-slider/{id}', [BannerController::class, 'destroy'])->middleware('panel.can:delete-sliders');
    Route::post('/activate-slider/{id}', [BannerController::class, 'activate'])->middleware('panel.can:activate-sliders');
    Route::delete('/realdelete-slider/{id}', [BannerController::class, 'delete'])->middleware('panel.can:delete-sliders');


    //Rutas para administrador: Mensaje de la semana (nueva versión)
    Route::get('/show-news', [NewsController::class, 'show'])->middleware('panel.can:view-news');
    Route::get('/show-looks', [NewsController::class, 'look'])->middleware('panel.can:view-news');
    Route::post('/addnews', [NewsController::class, 'store'])->middleware('panel.can:create-news');
    Route::get('/view-news/{id}', [NewsController::class, 'view'])->middleware('panel.can:view-news');
    Route::post('/update-news/{id}', [NewsController::class, 'edit'])->middleware('panel.can:edit-news');
    Route::post('/delete-news/{id}', [NewsController::class, 'destroy'])->middleware('panel.can:deactivate-news');
    Route::post('/activate-news/{id}', [NewsController::class, 'activate'])->middleware('panel.can:activate-news');
    Route::delete('/realdelete-news/{id}', [NewsController::class, 'delete'])->middleware('panel.can:delete-news');
    Route::get('/admin/news', [NewsController::class, 'adminindex'])->middleware('panel.can:view-news')->name('news.index');

    //Rutas para administrador: Roles de usuario
    Route::get('/allroles', [RoleController::class, 'index'])->middleware('panel.can:view-roles');
    Route::get('/new-role', [RoleController::class, 'roles'])->middleware('panel.can:create-roles');
    Route::post('/addrole', [RoleController::class, 'store'])->middleware('panel.can:create-roles');
    Route::get('/show-roles', [RoleController::class, 'show'])->middleware('panel.can:view-roles');
    Route::get('/update-role/{id}', [RoleController::class, 'update'])->middleware('panel.can:edit-roles');
    Route::post('/updaterole/{id}', [RoleController::class, 'edit'])->middleware('panel.can:edit-roles');
    Route::post('/delete-role/{id}', [RoleController::class, 'delete'])->middleware('panel.can:delete-roles');

    //Rutas para administrador: Usuarios
    Route::get('/show-users', [AdminController::class, 'ushow'])->middleware('panel.can:view-users');
    Route::post('/adduser', [AdminController::class, 'ustore'])->middleware('panel.can:create-users');
    Route::get('/view-user/{id}', [AdminController::class, 'uview'])->middleware('panel.can:view-users');
    Route::post('/update-user/{id}', [AdminController::class, 'uedit'])->middleware('panel.can:edit-users');
    Route::post('/delete-user/{id}', [AdminController::class, 'udestroy'])->middleware('panel.can:deactivate-users');
    Route::post('/activate-user/{id}', [AdminController::class, 'uactivate'])->middleware('panel.can:activate-users');
    Route::delete('/realdelete-user/{id}', [AdminController::class, 'udelete'])->middleware('panel.can:delete-users');
    Route::post('/users/bulk-delete', [AdminController::class, 'ubulkDelete'])
        ->middleware('panel.can:delete-users')
        ->name('admin.users.bulk_delete');
    Route::post('/users/{id}/resend-verification', [AdminController::class, 'uresendVerification'])
        ->middleware('panel.can:edit-users')
        ->name('admin.users.resend_verification');

    // Gestión de accesos (solo superadministrador)
    Route::middleware('superadmin')->group(function () {
        Route::get('/access-control', [AdminController::class, 'accessControl'])->name('access.control');
        Route::post('/access-control/users/{user}', [AdminController::class, 'updateUserAccess'])->name('access.control.update');
        Route::post('/access-control/users/{user}/test-permission', [AdminController::class, 'testUserPermission'])->name('access.control.test');
    });

    //Rutas para administrador: Centro de notificaciones
    Route::get('/topbar', [AdminController::class, 'center']);
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::get('/suggestions', [AdminController::class, 'suggestions'])->name('suggestions');
    Route::post('/suggestions', [AdminController::class, 'storeSuggestion'])->name('suggestions.store');

    //Rutas para administrador: Categorías de audios
    Route::get('/new-category', [CategoryController::class, 'category'])->middleware('panel.can:create-categories');
    Route::post('/addcategory', [CategoryController::class, 'store'])->middleware('panel.can:create-categories');
    Route::get('/show-categories', [CategoryController::class, 'show'])->middleware('panel.can:view-categories');
    Route::get('/update-category/{id}', [CategoryController::class, 'update'])->middleware('panel.can:edit-categories');
    Route::post('/updatecategory/{id}', [CategoryController::class, 'edit'])->middleware('panel.can:edit-categories');
    Route::post('/delete-category/{id}', [CategoryController::class, 'delete'])->middleware('panel.can:delete-categories');



    //Rutas para administrador: Podcast
    Route::get('/new-podcast', [PodcastController::class, 'podcast'])->middleware('panel.can:create-podcasts');
    Route::post('/addpodcast', [PodcastController::class, 'store'])->middleware('panel.can:create-podcasts');
    Route::get('/show-podcasts', [PodcastController::class, 'show'])->middleware('panel.can:view-podcasts');
    Route::get('/update-podcast/{id}', [PodcastController::class, 'update'])->middleware('panel.can:edit-podcasts');
    Route::post('/updatepodcast/{id}', [PodcastController::class, 'edit'])->middleware('panel.can:edit-podcasts');
    Route::post('/delete-podcast/{id}', [PodcastController::class, 'delete'])->middleware('panel.can:delete-podcasts');

    //Rutas para administrador: Clientes API (emisora)
    Route::get('/show-api-clients', [ApiClientController::class, 'show'])->middleware('panel.can:manage-api-clients');
    Route::post('/add-api-client', [ApiClientController::class, 'store'])->middleware('panel.can:manage-api-clients');
    Route::post('/toggle-api-client/{id}', [ApiClientController::class, 'toggle'])->middleware('panel.can:manage-api-clients');
    Route::delete('/delete-api-client/{id}', [ApiClientController::class, 'destroy'])->middleware('panel.can:manage-api-clients');
    Route::get('/api-stats', [ApiClientController::class, 'stats'])->middleware('panel.can:manage-api-clients');

    //Rutas para administrador: Donaciones y campaña Bre-B
    Route::get('/show-donations', [AdminDonationController::class, 'index'])
        ->middleware('panel.can:view-donations')
        ->name('admin.donations.index');
    Route::get('/donations/export', [AdminDonationController::class, 'exportCsv'])
        ->middleware('panel.can:view-donations')
        ->name('admin.donations.export');
    Route::post('/donations/manual', [AdminDonationController::class, 'store'])
        ->middleware('panel.can:manage-donations')
        ->name('admin.donations.store');
    Route::post('/donations/{id}/status', [AdminDonationController::class, 'updateStatus'])
        ->middleware('panel.can:manage-donations')
        ->name('admin.donations.status');
    Route::delete('/donations/{id}', [AdminDonationController::class, 'destroy'])
        ->middleware('panel.can:manage-donations')
        ->name('admin.donations.destroy');
    Route::post('/donations/campaign', [AdminDonationController::class, 'updateCampaign'])
        ->middleware('panel.can:manage-donations')
        ->name('admin.donations.campaign');

    //Rutas para administrador: Eventos Especiales y Cortinas Publicitarias
    Route::get('/show-events', [SpecialEventController::class, 'index'])
        ->middleware('panel.can:view-events')
        ->name('admin.events.index');
    Route::get('/events/create', [SpecialEventController::class, 'create'])
        ->middleware('panel.can:create-events')
        ->name('admin.events.create');
    Route::post('/addevents', [SpecialEventController::class, 'store'])
        ->middleware('panel.can:create-events')
        ->name('admin.events.store');
    Route::get('/events/{specialEvent}/edit', [SpecialEventController::class, 'edit'])
        ->middleware('panel.can:edit-events')
        ->name('admin.events.edit');
    Route::post('/update-event/{specialEvent}', [SpecialEventController::class, 'update'])
        ->middleware('panel.can:edit-events')
        ->name('admin.events.update');
    Route::post('/toggle-event/{specialEvent}', [SpecialEventController::class, 'toggle'])
        ->middleware('panel.can:edit-events')
        ->name('admin.events.toggle');
    Route::delete('/delete-event/{specialEvent}', [SpecialEventController::class, 'destroy'])
        ->middleware('panel.can:delete-events')
        ->name('admin.events.destroy');
});

Route::post('/api/privacy-acceptance', [PrivacyController::class, 'recordAcceptance'])->middleware('throttle:20,1')->name('privacy.acceptance');

// Rutas para las políticas
Route::prefix('legal')->group(function () {
    Route::get('privacy', [PrivacyController::class, 'privacy'])->name('privacy-policy');
    Route::get('cookies', [PrivacyController::class, 'cookies'])->name('cookies-policy');
    Route::get('terms', [PrivacyController::class, 'terms'])->name('terms-conditions');
});



Route::get('/opinion', [NewsController::class, 'opinion']);

Route::get('/history', [NewsController::class, 'history']);

Route::get('/newsweek', [NewsController::class, 'newsweek']);


Route::get('/worship-home', [VerseController::class, 'history']);
Route::get('/single-feed/{date}', [VerseController::class, 'single']);


Route::get('/showpost/{slug}', [NewsController::class, 'index']);

Route::get('/showworship/{slug}', [WorshipController::class, 'index']);

Route::get('/bischool-home', [BischoolController::class, 'history']);


//Rutas para suscripción de email para mailing list

Route::get('/donate', [DonateController::class, 'index'])->name('donate');
Route::redirect('/donaciones', '/donate', 301);
Route::post('/adddonor', [DonateController::class, 'create'])->middleware('throttle:20,1');
Route::post('/donate/report-breb', [DonateController::class, 'reportBreb'])
    ->middleware('throttle:10,1')
    ->name('donate.report_breb');


Route::get('/', [HomeContentController::class, 'index'])->name('home');
Route::post('/newsuscriber', [HomeContentController::class, 'suscriberemail'])->middleware('throttle:20,1');
Route::get('/search', [HomeContentController::class, 'search']);
// Ruta API para obtener la información del programa actual
Route::get('/api/programa-actual', [HomeContentController::class, 'getProgramaActual']);

// Culto en Vivo: página pública.
Route::get('/en-vivo', [LiveController::class, 'index'])->name('live.index');


Route::get('/objetivos', [RutasController::class, 'objetivos']);
Route::get('/mision', [RutasController::class, 'mision']);
Route::get('/privacy', [RutasController::class, 'privacy']);
Route::get('/rights', [RutasController::class, 'rights']);
Route::get('/pqr', [RutasController::class, 'pqrs']);
Route::get('/data', [RutasController::class, 'data']);
Route::get('/meta', [RutasController::class, 'meta']);
Route::get('/declaracion', [RutasController::class, 'declaracion']);
Route::get('/mensajero', [RutasController::class, 'mensajero']);
Route::get('/lumbrera', [RutasController::class, 'lumbrera']);
Route::get('/live', [HomeContentController::class, 'liveverse']);
Route::get('/ojos', [RutasController::class, 'ojos']);
Route::get('/herencia', [RutasController::class, 'herencia']);



Route::prefix('biblia')->name('biblia.')->group(function () {
    // Página
    Route::get('/', [BibleController::class, 'index'])->name('index');

    // Primero las rutas específicas (para que no las capture {libro})
    Route::get('/api/buscar', [BibleController::class, 'apiSearch'])->name('api.search');
    Route::get('/api/libros', [BibleController::class, 'apiBooks'])->name('api.books');
    Route::get('/api/libros/organizados', [BibleController::class, 'apiBooksOrganized'])->name('api.books.organized');
    Route::get('/api/inicio', [BibleController::class, 'apiStart'])->name('api.start');
    Route::get('/api/exportar', [BibleController::class, 'apiExport'])->name('api.export');

    // Versículos favoritos, colores, notas y fechas de estudio (cuentas autenticadas y verificadas)
    Route::middleware(['auth', 'verified'])->group(function () {
        Route::get('/api/user-verses', [UserBibleVerseController::class, 'index'])->name('api.user_verses.index');
        Route::post('/api/user-verses', [UserBibleVerseController::class, 'upsert'])->name('api.user_verses.upsert');
        Route::post('/api/user-verses/sync', [UserBibleVerseController::class, 'syncFromLocal'])->name('api.user_verses.sync');
        Route::delete('/api/user-verses/{book}/{chapter}/{verse}', [UserBibleVerseController::class, 'destroy'])
            ->where('book', '[a-z0-9\-]+')
            ->where('chapter', '\d+')
            ->where('verse', '\d+')
            ->name('api.user_verses.destroy');
    });

    // Luego las dinámicas, con restricciones
    Route::get('/api/{libro}/{cap}/page/{page}', [BibleController::class, 'apiChapterPaginated'])
        ->where('libro', '[a-z0-9\-]+')
        ->where('cap', '\d+')
        ->where('page', '\d+')
        ->name('api.chapter.paginated');

    Route::get('/api/{libro}/{cap}/{vers}', [BibleController::class, 'apiVerse'])
        ->where('libro', '[a-z0-9\-]+')
        ->where('cap', '\d+')
        ->where('vers', '\d+')
        ->name('api.verse');

    Route::get('/api/{libro}/{cap}', [BibleController::class, 'apiChapter'])
        ->where('libro', '[a-z0-9\-]+')
        ->where('cap', '\d+')
        ->name('api.chapter');

    Route::get('/api/{libro}', [BibleController::class, 'apiChapters'])
        ->where('libro', '[a-z0-9\-]+')
        ->name('api.chapters');
});

// Rutas públicas para ver programación
Route::get('/eventos', [SpecialEventPublicController::class, 'index'])->name('events.index');
Route::get('/eventos/{slug}/calendar.ics', [SpecialEventPublicController::class, 'calendar'])
    ->where('slug', '[A-Za-z0-9\-]+')
    ->name('events.ics');
Route::get('/eventos/{slug}', [SpecialEventPublicController::class, 'show'])
    ->where('slug', '[A-Za-z0-9\-]+')
    ->name('events.show');
Route::post('/api/event-ads/{specialEvent}/click', [SpecialEventPublicController::class, 'trackClick'])
    ->middleware('throttle:60,1')
    ->name('events.ad.click');

Route::get('/programacion', function() {
    $schedules = \App\Models\Schedule::whereNull('deleted_at')
        ->orderBy('day')
        ->orderBy('start')
        ->get()
        ->groupBy('day');

    return view('public.schedule', compact('schedules'));
})->name('public.schedule');

Route::get('/programa-actual', [ScheduleController::class, 'getCurrentProgram'])
    ->name('public.current.program');

// Mi cuenta pública, Passkeys y Mis Versículos guardados
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/mi-cuenta', [AccountController::class, 'index'])->name('account.index');
    Route::post('/mi-cuenta/perfil', [AccountController::class, 'updateProfile'])->name('account.profile.update');
    Route::get('/mis-versiculos', [UserBibleVerseController::class, 'savedPage'])->name('account.verses');
});

// Rutas para ver los registros de culto en la parte pública
Route::get('/worship', [WorshipController::class, 'publicIndex'])->name('worship.public.index');
Route::get('/worship/{slug}', [WorshipController::class, 'publicShow'])->name('worship.public.show');

// Rutas públicas de la Biblioteca
Route::get('/library', [LibraryController::class, 'publicIndex'])->name('library.index');
Route::get('/library/download/{id}', [LibraryController::class, 'download'])
    ->where('id', '[0-9]+')
    ->name('library.download');
Route::get('/library/{slug}', [LibraryController::class, 'publicShow'])
    ->where('slug', '[A-Za-z0-9\-]+')
    ->name('library.show');

// Ruta sobre el sistema, versión SemVer y stack tecnológico
Route::get('/about', [AboutController::class, 'index'])->name('about');

// Sitemap XML dinámico para buscadores (Google Search Console, Bing)
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// Archivo de verificación de clave IndexNow (/{key}.txt)
Route::get('/{key}.txt', [IndexNowController::class, 'keyFile'])
    ->where('key', '[A-Za-z0-9\-]{8,128}')
    ->name('indexnow.key');

// Fallback al final de todas las rutas
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
