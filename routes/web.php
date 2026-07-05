<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectFieldController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ============================================================
// REDIRECTION PAR DÉFAUT
// ============================================================
Route::get('/', function () {
    return redirect('/dashboard');
});

// ============================================================
// AUTHENTIFICATION
// ============================================================
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ============================================================
// INSCRIPTION
// ============================================================
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// ============================================================
// ROUTES PROTÉGÉES
// ============================================================
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ============================================================
    // ABONNEMENT
    // ============================================================
    Route::get('/subscription', [SubscriptionController::class, 'index'])->name('subscription.index');
    Route::get('/subscription/whatsapp', [SubscriptionController::class, 'whatsapp'])->name('subscription.whatsapp');

    // Projets
    Route::prefix('projects')->name('projects.')->group(function () {
        Route::get('/', [ProjectController::class, 'index'])->name('index');
        Route::get('/create', [ProjectController::class, 'create'])->name('create');
        Route::post('/', [ProjectController::class, 'store'])->name('store');
        Route::get('/{project}', [ProjectController::class, 'show'])->name('show');
        Route::get('/{project}/edit', [ProjectController::class, 'edit'])->name('edit');
        Route::put('/{project}', [ProjectController::class, 'update'])->name('update');
        Route::delete('/{project}', [ProjectController::class, 'destroy'])->name('destroy');
        Route::post('/{project}/select', [ProjectController::class, 'select'])->name('select');
        Route::post('/deselect', [ProjectController::class, 'deselect'])->name('deselect');
        Route::post('/{project}/share', [ProjectController::class, 'share'])->name('share');
        Route::put('/{project}/update-permission/{user}', [ProjectController::class, 'updatePermission'])->name('update-permission');
        Route::delete('/{project}/remove-access/{user}', [ProjectController::class, 'removeAccess'])->name('remove-access');
    });

    // Champs personnalisés
    Route::prefix('projects/{project}/fields')->name('fields.')->group(function () {
        Route::get('/', [ProjectFieldController::class, 'index'])->name('index');
        Route::get('/create', [ProjectFieldController::class, 'create'])->name('create');
        Route::post('/', [ProjectFieldController::class, 'store'])->name('store');
    });

    Route::prefix('fields')->name('fields.')->group(function () {
        Route::get('/{field}/edit', [ProjectFieldController::class, 'edit'])->name('edit');
        Route::put('/{field}', [ProjectFieldController::class, 'update'])->name('update');
        Route::delete('/{field}', [ProjectFieldController::class, 'destroy'])->name('destroy');
    });

    // Patients
    Route::prefix('patients')->name('patients.')->group(function () {
        Route::get('/', [PatientController::class, 'index'])->name('index');
        Route::get('/search', [PatientController::class, 'search'])->name('search');
        Route::get('/advanced-search', [PatientController::class, 'advancedSearch'])->name('advanced-search');
        Route::get('/create', [PatientController::class, 'create'])->name('create');
        Route::post('/', [PatientController::class, 'store'])->name('store');
        Route::get('/{patient}', [PatientController::class, 'show'])->name('show');
        Route::get('/{patient}/edit', [PatientController::class, 'edit'])->name('edit');
        Route::put('/{patient}', [PatientController::class, 'update'])->name('update');
        Route::delete('/{patient}', [PatientController::class, 'destroy'])->name('destroy');
    });

    // Export/Import
    Route::get('/export/excel', [PatientController::class, 'export'])->name('export.excel');
    Route::post('/import/excel', [PatientController::class, 'import'])->name('import.excel');
    Route::get('/export/sql', [PatientController::class, 'exportSql'])->name('export.sql');
    Route::get('/export/template', [PatientController::class, 'exportTemplate'])->name('export.template');

    // API Routes
    Route::prefix('api')->name('api.')->group(function () {
        Route::get('/patients/search', [PatientController::class, 'apiSearch'])->name('patients.search');
        Route::get('/stats/project/{project}', [DashboardController::class, 'apiProjectStats'])->name('stats.project');
    });

    // ============================================================
    // ADMINISTRATION
    // ============================================================
    Route::prefix('admin')->name('admin.')->group(function () {

        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/statistics', [AdminDashboardController::class, 'statistics'])->name('statistics');

        // Gestion des utilisateurs
        Route::get('/users/pending', [UserController::class, 'pending'])->name('users.pending');
        Route::post('/users/{user}/activate', [UserController::class, 'activate'])->name('users.activate');
        Route::delete('/users/{user}/reject', [UserController::class, 'reject'])->name('users.reject');
        Route::post('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::post('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
        Route::post('/users/{user}/update-subscription', [UserController::class, 'updateSubscription'])->name('users.update-subscription');

        Route::resource('users', UserController::class);

        // Journal d'activité
        Route::get('/activity-logs', [UserController::class, 'activityLogs'])->name('activity-logs');
        Route::get('/activity-logs/export', [UserController::class, 'exportActivityLogs'])->name('activity-logs.export');

        // Sauvegarde
        Route::get('/backup', [AdminDashboardController::class, 'backup'])->name('backup');
        Route::get('/backup/download', [AdminDashboardController::class, 'downloadBackup'])->name('backup.download');

        // Configuration
        Route::get('/settings', [AdminDashboardController::class, 'settings'])->name('settings');
        Route::post('/settings', [AdminDashboardController::class, 'updateSettings'])->name('settings.update');
    });
});

// ============================================================
// FALLBACK
// ============================================================
Route::fallback(function () {
    abort(404, 'La page que vous recherchez n\'existe pas.');
});