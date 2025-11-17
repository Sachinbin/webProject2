<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\EmployeeController;

Route::get('/', fn() => redirect('/employees'));

// Companies CRUD
Route::resource('companies', CompanyController::class);

// DataTables AJAX endpoint (must be above resource)
Route::get('employees/data', [EmployeeController::class, 'getData'])->name('employees.data');

// Employees CRUD
Route::resource('employees', EmployeeController::class);




