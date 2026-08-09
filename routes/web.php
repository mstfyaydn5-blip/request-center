<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\InviteCodeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TicketMessageController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Language Switch
|--------------------------------------------------------------------------
*/

Route::get('/language/{locale}', function ($locale) {

    if (! in_array($locale, ['ar', 'en'])) {
        abort(404);
    }

    session(['locale' => $locale]);

    return back();

})->name('language.switch');

/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // وباقي الراوتات تبقى كما هي...

    /*
    |--------------------------------------------------------------------------
    | Tickets
    |--------------------------------------------------------------------------
    */

    Route::resource('tickets', TicketController::class);

    Route::patch('/tickets/{ticket}/status', [TicketController::class, 'updateStatus'])
        ->name('tickets.status.update');

    Route::post('/tickets/{ticket}/assign', [TicketController::class, 'assign'])
        ->name('tickets.assign');

    /*
    |--------------------------------------------------------------------------
    | Ticket Messages
    |--------------------------------------------------------------------------
    */

    Route::post('/tickets/{ticket}/messages', [TicketMessageController::class, 'store'])
        ->name('tickets.messages.store');

    Route::delete('/ticket-messages/{ticketMessage}', [TicketMessageController::class, 'destroy'])
        ->name('ticket-messages.destroy');

    /*
    |--------------------------------------------------------------------------
    | Management (Manager / Admin)
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:manager,admin'])->group(function () {

        // Departments
        Route::resource('departments', DepartmentController::class)
            ->except(['show']);

        // Invite Codes
        Route::get('/invite-codes', [InviteCodeController::class, 'index'])
            ->name('invite-codes.index');

        Route::post('/invite-codes', [InviteCodeController::class, 'store'])
            ->name('invite-codes.store');

        Route::delete('/invite-codes/{inviteCode}', [InviteCodeController::class, 'destroy'])
            ->name('invite-codes.destroy');

        // Users
        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::get('/users/{user}/edit', [UserController::class, 'edit'])
            ->name('users.edit');

        Route::put('/users/{user}', [UserController::class, 'update'])
            ->name('users.update');

        Route::delete('/users/{user}', [UserController::class, 'destroy'])
            ->name('users.destroy');

        // Reports
        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');
    });

    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | Settings
    |--------------------------------------------------------------------------
    */

    Route::prefix('settings')
        ->name('settings.')
        ->group(function () {

            Route::get('/', [SettingsController::class, 'index'])
                ->name('index');

            Route::get('/account', [SettingsController::class, 'account'])
                ->name('account');

            Route::get('/security', [SettingsController::class, 'security'])
                ->name('security');

            Route::get('/appearance', [SettingsController::class, 'appearance'])
                ->name('appearance');

            Route::get('/notifications', [SettingsController::class, 'notifications'])
                ->name('notifications');

            Route::get('/tickets', [SettingsController::class, 'tickets'])
                ->name('tickets');

            Route::get('/system', [SettingsController::class, 'system'])
                ->name('system');

            Route::post('/system', [SettingsController::class, 'updateSystem'])
                ->name('system.update');

            Route::get('/admin', [SettingsController::class, 'admin'])
                ->name('admin');

            Route::view('/danger', 'settings.danger')
                ->name('danger');

            /*
            |--------------------------------------------------------------------------
            | Admin Tools
            |--------------------------------------------------------------------------
            */

            Route::post('/admin/cache-clear', [SettingsController::class, 'cacheClear'])
                ->name('admin.cache-clear');

            Route::post('/admin/optimize', [SettingsController::class, 'optimize'])
                ->name('admin.optimize');

            Route::post('/admin/backup', [SettingsController::class, 'backup'])
                ->name('admin.backup');

            Route::post('/admin/maintenance-on', [SettingsController::class, 'maintenanceOn'])
                ->name('admin.maintenance-on');

            Route::post('/admin/maintenance-off', [SettingsController::class, 'maintenanceOff'])
                ->name('admin.maintenance-off');

        });

});

require __DIR__.'/auth.php';