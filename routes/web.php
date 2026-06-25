<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperAdmin\DashboardController;
use App\Http\Controllers\SuperAdmin\DinasController;
use App\Http\Controllers\SuperAdmin\UserAdminController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\SuperAdmin\DatasetTemplateController;
use App\Http\Controllers\Admin\DatasetTemplateAdmin;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DatasetTahunanController;

Route::get('/', function () {
    if (Auth::check()) {
        $user = Auth::user();
        if ($user->role === 'super_admin') {
            return redirect()->route('super-admin.dashboard');
        } elseif ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
    }
    return view('welcome');
})->name('welcome');


Route::middleware(['auth', 'role:super_admin'])
    ->group(function () {

    Route::get('/super-admin',[DashboardController::class, 'index'])->name('super-admin.dashboard');
    Route::patch('super-admin/admin/{admin}/toggle-status',[UserAdminController::class, 'toggleStatus'])->name('admin.toggle-status');
    Route::resource('super-admin/dinas',DinasController::class);
    Route::patch('super-admin/dinas/{dina}/toggle-status',[DinasController::class, 'toggleStatus'])->name('dinas.toggle-status');
    Route::resource('super-admin/admin',UserAdminController::class)->except(['show','destroy',]);

    Route::resource('super-admin/dataset-template',DatasetTemplateController::class);
    Route::get('super-admin/dataset-template/{datasetTemplate}/download',[DatasetTemplateController::class, 'download'])->name('dataset-template.download');
});



Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/',[AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/dataset-template',[DatasetTemplateAdmin::class, 'index'])->name('dataset-template.index');
    Route::get('/dataset-template/{datasetTemplate}/download',[DatasetTemplateAdmin::class, 'download'])->name('dataset-template.download');
    Route::get('/upload-data',[DatasetTahunanController::class, 'create'])->name('upload-data.create');
    Route::post('/upload-data',[DatasetTahunanController::class, 'store'])->name('upload-data.store');
    Route::get('/data-tahunan',[DatasetTahunanController::class, 'index'])->name('dataset-tahunan.index');

    Route::get('/dataset-tahunan/{datasetTahunan}/download',[DatasetTahunanController::class, 'download'])->name('dataset-tahunan.download');
    
    Route::get('/logout', function () 
        {Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/');})->name('logout');

});

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

// Logout Route yang fleksibel
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// Optional: Support logout dari berbagai path
Route::post('/super-admin/logout', function () {
    return redirect()->route('logout');
});

Route::post('/admin/logout', function () {
    return redirect()->route('logout');
});


require __DIR__.'/auth.php';