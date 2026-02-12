<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\logincontroller;
use App\Http\Controllers\logoutcontroller;
use App\Http\Controllers\admin\users\adminusercontroller;

Route::get('/', [logincontroller::class , 'index'])->name('login');
Route::post('/login', [logincontroller::class , 'login'])->name('login.post');
Route::post('/logout', [logoutcontroller::class , 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/admin-dashboard', function () {
            return view('dashboard.admin.admin-dashboard');
        }
        )->name('admin.dashboard');

        Route::get('/admin/users', [adminusercontroller::class , 'index'])->name('admin.users');
        Route::get('/admin/users/create', [adminusercontroller::class , 'create'])->name('admin.users.create');
        Route::post('/admin/users', [adminusercontroller::class , 'store'])->name('admin.users.store');
        Route::get('/admin/users/{user}/edit', [adminusercontroller::class , 'edit'])->name('admin.users.edit');
        Route::put('/admin/users/{user}', [adminusercontroller::class , 'update'])->name('admin.users.update');
        Route::delete('/admin/users/{user}', [adminusercontroller::class , 'destroy'])->name('admin.users.destroy');

        Route::get('/hr-dashboard', function () {
            return view('dashboard.hr.hr-dashboard');
        }
        )->name('hr.dashboard');

        Route::get('/employees-dashboard', function () {
            return view('dashboard.employees.employees-dashboard');
        }
        )->name('employee.dashboard');
    });
