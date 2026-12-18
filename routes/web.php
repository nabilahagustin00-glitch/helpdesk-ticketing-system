<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $role = auth()->user()->role;
    if ($role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($role === 'teknisi') {
        return redirect()->route('teknisi.dashboard');
    }
    return redirect()->route('user.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/admin/dashboard', function () {
        return view('dashboard-admin');
    })->middleware('role:admin')->name('admin.dashboard');

    Route::get('/user/dashboard', function () {
        return view('dashboard-user');
    })->middleware('role:user')->name('user.dashboard');

    Route::get('/teknisi/dashboard', function () {
        return view('dashboard-teknisi');
    })->middleware('role:teknisi')->name('teknisi.dashboard');

    Route::resource('tickets', TicketController::class);
    Route::get('tickets/{ticket}/download', [TicketController::class, 'download'])->name('tickets.download');
    Route::resource('categories', CategoryController::class);
});

require __DIR__.'/auth.php';