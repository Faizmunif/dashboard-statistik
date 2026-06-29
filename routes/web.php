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
use App\Http\Controllers\SuperAdmin\DatasetTahunanController as SuperAdminDatasetTahunanController;
use App\Http\Controllers\SuperAdmin\MonitoringController;
use App\Http\Controllers\Admin\ChartConfigController;
use App\Http\Controllers\PublicController;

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

Route::get('/statistik', [PublicController::class, 'index'])->name('public.index');
Route::get('/dataset/{datasetTahunan}',[PublicController::class, 'show'])->name('public.dataset.show');

Route::middleware(['auth', 'role:super_admin'])
    ->group(function () {

    Route::get('/super-admin',[DashboardController::class, 'index'])->name('super-admin.dashboard');
    Route::patch('super-admin/admin/{admin}/toggle-status',[UserAdminController::class, 'toggleStatus'])->name('admin.toggle-status');
    Route::resource('super-admin/dinas',DinasController::class);
    Route::patch('super-admin/dinas/{dina}/toggle-status',[DinasController::class, 'toggleStatus'])->name('dinas.toggle-status');
    Route::resource('super-admin/admin',UserAdminController::class)->except(['show','destroy',]);

    Route::resource('super-admin/dataset-template',DatasetTemplateController::class);
    Route::get('super-admin/dataset-template/{datasetTemplate}/download',[DatasetTemplateController::class, 'download'])->name('dataset-template.download');
    Route::get('super-admin/dataset-tahunan',[SuperAdminDatasetTahunanController::class, 'index'])->name('dataset-tahunan.index');
    Route::get('super-admin/dataset-tahunan/{datasetTahunan}',[SuperAdminDatasetTahunanController::class, 'show'])->name('dataset-tahunan.show');
    Route::patch('super-admin/dataset-tahunan/{datasetTahunan}/approve',[SuperAdminDatasetTahunanController::class, 'approve'])->name('dataset-tahunan.approve');
    Route::patch('super-admin/dataset-tahunan/{datasetTahunan}/reject',[SuperAdminDatasetTahunanController::class, 'reject'])->name('dataset-tahunan.reject');

    Route::patch('super-admin/dataset-tahunan/{datasetTahunan}/publish',[SuperAdminDatasetTahunanController::class, 'publish'])->name('dataset-tahunan.publish');
    Route::get('/monitoring',[MonitoringController::class, 'index'])->name('monitoring.index');
});



Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/',[AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/dataset-template',[DatasetTemplateAdmin::class, 'index'])->name('dataset-template.index');
    Route::get('/dataset-template/{datasetTemplate}/download',[DatasetTemplateAdmin::class, 'download'])->name('dataset-template.download');
    Route::get('/upload-data',[DatasetTahunanController::class, 'create'])->name('upload-data.create');
    Route::post('/upload-data',[DatasetTahunanController::class, 'store'])->name('upload-data.store');
    Route::get('/data-tahunan',[DatasetTahunanController::class, 'index'])->name('dataset-tahunan.index');

    Route::get('/dataset-tahunan/{datasetTahunan}/download',[DatasetTahunanController::class, 'download'])->name('dataset-tahunan.download');
    Route::get('/dataset-tahunan/{datasetTahunan}',[DatasetTahunanController::class, 'show'])->name('dataset-tahunan.show');
    Route::delete('/dataset-tahunan/{datasetTahunan}',[DatasetTahunanController::class, 'destroy'])->name('dataset-tahunan.destroy');
    
    Route::get('chart-config/{datasetTemplate}/create',[ChartConfigController::class,'create'])->name('chart-config.create');
    Route::resource('chart-config',ChartConfigController::class)->only([
        'index',
        'store',
        'edit',
        'update'
    ]);
    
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