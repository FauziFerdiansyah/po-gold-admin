<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoutingController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\RolesController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

require __DIR__ . '/auth.php';

Route::group(['prefix' => '/', 'middleware' => 'auth'], function () {
    Route::any('.well-known/{any}', function () {
        abort(404);
    })->where('any', '.*');
    // New explicit clean routes
    Route::view('dashboard', 'dashboard.home')->name('dashboard');
    Route::get('dashboard/index', function() { return redirect()->route('dashboard'); });

    // Users
    Route::get('users', [UsersController::class, 'index'])->name('users.index');
    Route::middleware('can:manage-users')->group(function () {
        Route::get('users/create', [UsersController::class, 'create'])->name('users.create');
        Route::post('users', [UsersController::class, 'store'])->name('users.store');
        Route::get('users/{user}/edit', [UsersController::class, 'edit'])->name('users.edit');
        Route::put('users/{user}', [UsersController::class, 'update'])->name('users.update');
        Route::delete('users/{user}', [UsersController::class, 'destroy'])->name('users.destroy');
    });
    Route::get('users/{user}', [UsersController::class, 'show'])->name('users.show');

    // Roles
    Route::get('roles', [RolesController::class, 'index'])->name('roles.index');
    Route::middleware('can:manage-roles')->group(function () {
        Route::get('roles/create', [RolesController::class, 'create'])->name('roles.create');
        Route::post('roles', [RolesController::class, 'store'])->name('roles.store');
        Route::get('roles/{role}/edit', [RolesController::class, 'edit'])->name('roles.edit');
        Route::put('roles/{role}', [RolesController::class, 'update'])->name('roles.update');
        Route::delete('roles/{role}', [RolesController::class, 'destroy'])->name('roles.destroy');
    });
    Route::get('roles/{role}', [RolesController::class, 'show'])->name('roles.show');

    Route::get('profile', function() {
        $user = Illuminate\Support\Facades\Auth::user();
        return view('profile.show', compact('user'));
    })->name('profile.show');

    // Docs routes (backup existing menu and pages)
    Route::get('docs', function () { return redirect()->route('docs.dashboard'); });
    Route::view('docs/dashboard', 'dashboard.index')->name('docs.dashboard');
    Route::get('docs/{first}/{second}/{third}', [RoutingController::class, 'thirdLevel'])->name('docs.third');
    Route::get('docs/{first}/{second}', [RoutingController::class, 'secondLevel'])->name('docs.second');
    Route::get('docs/{any}', [RoutingController::class, 'root'])->name('docs.any');
    // legacy route names used by template docs
    Route::prefix('docs')->group(function(){
        Route::get('{first}/{second}/{third}', [RoutingController::class, 'thirdLevel'])->name('third');
        Route::get('{first}/{second}', [RoutingController::class, 'secondLevel'])->name('second');
        Route::get('{any}', [RoutingController::class, 'root'])->name('any');
    });

    // Disable original wildcard routes to prevent collision with clean routes
});
