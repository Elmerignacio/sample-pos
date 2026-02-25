<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\admin_controller;

Route::prefix('admin')->name('admin.')->group(function () {
    // Admin Dashboard
    Route::get('/dashboard', [admin_controller::class, 'dashboard_index'])->name('dashboard');
    
    Route::get('/category', [admin_controller::class, 'category_index'])->name('category');

    Route::get('/item', [admin_controller::class, 'item_index'])->name('item');
    
    Route::get('/supplier', [admin_controller::class, 'supplier_index'])->name('supplier');
    
    Route::get('/employee', [admin_controller::class, 'employee_index'])->name('employee');

    Route::get('/transaction', [admin_controller::class, 'transaction_index'])->name('transaction');

      Route::get('/report', [admin_controller::class, 'report_index'])->name('report');

});
