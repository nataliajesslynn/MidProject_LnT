<?php

use App\Http\Controllers\EmployeeControllerAPI;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    // Route::get('/employees', [EmployeeControllerAPI::class, 'index'])->name('employees.index');
    // Route::get('/employees/create', [EmployeeControllerAPI::class, 'create'])->name('employees.create');
    // Route::post('/employees', [EmployeeControllerAPI::class, 'store'])->name('employees.store');
    // Route::get('/employees/{employee}/edit', [EmployeeControllerAPI::class, 'edit'])->name('employees.edit');
    // Route::put('/employees/{employee}', [EmployeeControllerAPI::class, 'update'])->name('employees.update');
    // Route::delete('/employees/{employee}', [EmployeeControllerAPI::class, 'destroy'])->name('employees.destroy');
    Route::apiresource('employees', EmployeeControllerAPI::class);
});
