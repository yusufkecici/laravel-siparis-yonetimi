<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BranchController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ReportController; // YENİ: ReportController'ı dahil ettik.
use App\Http\Controllers\Branch\DashboardController as BranchDashboardController;
use App\Http\Controllers\Branch\OrderController as BranchOrderController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', 'redirect.role'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


// Admin Rotaları
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('products', ProductController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('branches', BranchController::class);
    Route::resource('orders', AdminOrderController::class)->only(['index', 'show', 'update']);
    Route::get('/orders/{order}/pdf', [AdminOrderController::class, 'downloadPDF'])->name('orders.pdf');

    // YENİ: Raporlama Sayfası Rotaları
    Route::get('/raporlar', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/raporlar/indir', [ReportController::class, 'downloadPDF'])->name('reports.download');
});

// Şube Rotaları
Route::prefix('sube')->name('sube.')->middleware(['auth'])->group(function() {
    Route::get('/dashboard', [BranchDashboardController::class, 'index'])->name('dashboard');
    Route::get('/yeni-siparis', [BranchOrderController::class, 'create'])->name('orders.create');
    Route::get('/siparislerim', [BranchOrderController::class, 'index'])->name('orders.index');
    Route::get('/siparislerim/{order}', [BranchOrderController::class, 'show'])->name('orders.show');
    Route::get('/siparislerim/{order}/pdf', [BranchOrderController::class, 'downloadPDF'])->name('orders.pdf');
});