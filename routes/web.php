<?php
use App\Http\Controllers\CategoryController;
use App\Models\Category;
use Illuminate\Support\Facades\Crypt;
use App\Http\Controllers\DashboardController;
use Laravel\Fortify\Http\Controllers\TwoFactorAuthenticatedSessionController;
use App\Models\PasswordEntry;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PasswordEntryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SecurityController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Carbon\Carbon;

use App\Http\Controllers\SuperAdmin\TenantController;


Route::post('/notifications/read', function () {
    \App\Models\Notification::where('user_id', auth()->id())
        ->update(['is_read' => true]);

    return response()->json(['success' => true]);
})->name('notifications.read');

// ✅ Import Spatie middleware classes directly
use Spatie\Permission\Middlewares\RoleMiddleware;
use Spatie\Permission\Middlewares\PermissionMiddleware;
Route::post('/vault/unlock', function () {
    session()->forget('vault_locked');
    return redirect()->route('dashboard');
})->name('vault.unlock');
// superadmin
Route::middleware(['auth', 'role:SuperAdmin'])->prefix('super')->name('super.')->group(function () {
    Route::resource('tenants', TenantController::class);
});
// 


Route::get('/passwords/trash', [PasswordEntryController::class, 'trash'])->name('passwords.trash');
Route::post('/passwords/restore/{id}', [PasswordEntryController::class, 'restore'])->name('passwords.restore');
Route::delete('/passwords/force-delete/{id}', [PasswordEntryController::class, 'forceDelete'])->name('passwords.forceDelete');

Route::get('/two-factor-challenge', [TwoFactorAuthenticatedSessionController::class, 'create'])
    ->name('two-factor.login'); // alias added

Route::post('/two-factor-challenge', [TwoFactorAuthenticatedSessionController::class, 'store'])
    ->name('two-factor.challenge');
    
Route::get('/two-factor-challenge', function () {
    return view('auth.two-factor-challenge');
})->name('two-factor.show');

Route::get('/email-suggestions', [PasswordEntryController::class, 'suggestEmails'])->name('email.suggestions');
// update
Route::get('/users', [AdminController::class, 'user'])
    ->name('users')
    ->middleware('role:Admin');// delete

Route::get('/', function () {
    return view('auth.login');
});

Route::middleware('auth')->group(function () {
    Route::post('/settings/require-reauth', [SettingsController::class, 'requireReauth'])
    ->name('settings.requireReauth');


    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');

    Route::post('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.updateProfile');

    Route::post('/settings/security', [SettingsController::class, 'updateSecurity'])->name('settings.updateSecurity');

    Route::post('/settings/avatar', [SettingsController::class, 'updateAvatar'])->name('settings.updateAvatar');

    Route::post('/settings/notifications', [SettingsController::class, 'updateNotifications'])->name('settings.updateNotifications');

    Route::post('/settings/system-notifications', [SettingsController::class, 'updateSystemNotifications'])->name('settings.updateSystemNotifications');

    Route::post('/settings/logout-devices', [SettingsController::class, 'logoutOtherDevices'])->name('settings.logoutOtherDevices');

    Route::get('/settings/export-vault', [SettingsController::class, 'exportVault'])->name('settings.exportVault');

    Route::get('/settings/export-csv', [SettingsController::class, 'exportCsv'])->name('settings.exportCsv');

Route::post('/settings/import', [SettingsController::class, 'importData'])
    ->name('settings.importData');

    Route::post('/settings/delete-account', [SettingsController::class, 'deleteAccount'])->name('settings.deleteAccount');
Route::get('/admin/users/{id}/edit-password', [AdminController::class, 'editUserPassword'])->name('admin.users.edit-password');
Route::put('/admin/users/{id}/update-password', [AdminController::class, 'updateUserPassword'])->name('admin.users.update-password');
});
Route::get('/backup-passwords', [PasswordEntryController::class, 'backup'])
    ->name('passwords.backup')
    ->middleware('auth');



// suggestions
Route::get('/passwords/suggestions', [PasswordEntryController::class, 'getSuggestions'])->name('passwords.suggestions');

Route::get('/passwords/table', [App\Http\Controllers\PasswordEntryController::class, 'tableView'])->name('passwords.table');
Route::get('/passwords/table', [PasswordEntryController::class, 'tableView'])->name('passwords.tableView');

// new
Route::get('/passwords/frontable', [PasswordEntryController::class, 'frontable'])
    ->middleware(['auth', 'verified'])
    ->name('passwords.frontable');

Route::get('/passwords/expired', [PasswordEntryController::class, 'expired'])
    ->middleware(['auth', 'verified'])
    ->name('passwords.expired');

Route::get('/passwords/weak', [PasswordEntryController::class, 'weak'])
    ->middleware(['auth', 'verified'])
    ->name('passwords.weak');
// end
// dashboard
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});





// end
// PROFILE ROUTES
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/passwords/decrypt', [PasswordEntryController::class, 'decrypt'])->name('passwords.decrypt');
    Route::post('/passwords/share', [PasswordEntryController::class, 'share'])->name('passwords.share');
    Route::post('/passwords/share', [PasswordEntryController::class, 'share'])->name('passwords.share');
Route::post('/passwords/decrypt-social', [\App\Http\Controllers\PasswordEntryController::class, 'decryptSocial'])
    ->name('passwords.social.decrypt');

Route::middleware(['auth'])->group(function () {
    Route::resource('categories', CategoryController::class);
});



});
Route::get('/passwords', [PasswordEntryController::class, 'index'])->name('passwords.index');
Route::get('/passwords/create', [PasswordEntryController::class, 'create'])->name('passwords.create');
Route::post('/passwords', [PasswordEntryController::class, 'store'])->name('passwords.store');
// sharemodelnew
Route::post('/passwords/share/public', [PasswordEntryController::class, 'sharePublic'])->name('passwords.share.public');

// PASSWORD ROUTES
Route::post('/vault/lock', function () {
    session(['vault_locked' => true]);
    return response()->json(['locked' => true]);
})->middleware('auth');
Route::post('/vault/lock', [SecurityController::class, 'lock'])->name('vault.lock');
Route::get('/vault/locked', [SecurityController::class, 'locked'])->name('vault.locked');

// View Passwords (users with 'view passwords' permission)
Route::get('/passwords/{id}', [PasswordEntryController::class, 'show'])
    ->name('passwords.show')
    ->middleware(['auth', 'signed']);
    
Route::get('/passwords/details/{id}', [PasswordEntryController::class, 'showw'])
    ->name('passwords.showw')
    ->middleware('auth');Route::post('/settings/export-vault-confirm', [SettingsController::class, 'confirmExportVault'])
    ->name('settings.exportVaultConfirm');

Route::post('/settings/export-csv-confirm', [SettingsController::class, 'confirmExportCsv'])
    ->name('settings.exportCsvConfirm');
Route::post('/passwords/backup-confirm', [PasswordEntryController::class, 'backupConfirm'])
    ->name('passwords.backup.confirm');

// SOCIAL ACCOUNT EDIT + DELETE
Route::get('/social/{id}/edit', [PasswordEntryController::class, 'editSocial'])->name('social.edit');
Route::put('/social/{id}', [PasswordEntryController::class, 'updateSocial'])->name('social.update');
Route::delete('/social/{id}', [PasswordEntryController::class, 'deleteSocial'])->name('social.delete');

Route::get('/security-trust', [PasswordEntryController::class, 'securityPage'])
    ->name('security.trust')
    ->middleware('auth');


// Route::middleware([
//     'auth',
//     'Spatie\Permission\Middleware\PermissionMiddleware:edit passwords'
// ])->group(function () {
//     Route::get('/passwords/{id}/edit', [PasswordEntryController::class, 'edit'])->name('passwords.edit');
//     Route::put('/passwords/{id}', [PasswordEntryController::class, 'update'])->name('passwords.update');
// });
Route::middleware(['auth'])->group(function () {
    Route::get('/passwords/{id}/edit', [PasswordEntryController::class, 'edit'])->name('passwords.edit');
    Route::put('/passwords/{id}', [PasswordEntryController::class, 'update'])->name('passwords.update');
    Route::delete('/passwords/{id}', [PasswordEntryController::class, 'destroy'])->name('passwords.destroy');
});



// Route::middleware([
//     'auth',
// 'Spatie\Permission\Middleware\PermissionMiddleware:delete passwords'
// ])->group(function () {
//     Route::delete('/passwords/{id}', [PasswordEntryController::class, 'destroy'])->name('passwords.destroy');
// });
// Route::post('/security/ip/quick-enable', [SecurityController::class, 'quickEnable'])
//     ->name('security.ip.quickEnable')
//     ->middleware('auth');
// Route::post('/security/ip/disable', [SecurityController::class, 'disable'])
//     ->name('security.ip.disable')
//     ->middleware('auth');
Route::get('/settings/sample-csv', [SettingsController::class, 'sampleCsv'])
    ->name('settings.sampleCsv');

Route::middleware(['auth'])->group(function () {

    // Only Admin
    Route::middleware(['role:Admin'])->group(function () {
        Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
        Route::get('/admin/users/create', [AdminController::class, 'createUserForm'])->name('admin.users.create');
        Route::post('/admin/users/store', [AdminController::class, 'storeUser'])->name('admin.users.store');
        Route::delete('/admin/users/{id}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');

    });
});



require __DIR__.'/auth.php';
