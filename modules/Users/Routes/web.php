<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use Illuminate\Support\Facades\Route;
use Modules\Auth\Entities\CompanyProfile;
use Modules\Auth\Entities\User;
use Modules\Users\Http\Controllers\AdminController;
use Modules\Users\Http\Controllers\CompaniesController;
use Modules\Users\Http\Controllers\CustomersController;
use Modules\Users\Http\Controllers\MarketersController;
use Modules\Users\Http\Controllers\RolesController;

Route::get('share-company/{company}', function (CompanyProfile $company) {
})->name('share-company');

Route::prefix('dashboard')->name('dashboard.')
    ->middleware(['auth', 'role:admin',])
    ->group(function () {
        Route::middleware(['permission:manage-admins'])->group(function () {
            Route::resource('admin', AdminController::class)
                ->parameter('admin', 'user');

            Route::resource('role', RolesController::class);
        });
        Route::middleware('permission:manage-users')->group(function () {
            Route::resource('customer', CustomersController::class)
                ->parameter('customer', 'user')
                ->except(['create', 'store', 'show']);
            Route::resource('marketer', MarketersController::class)
                ->parameter('marketer', 'user')
                ->except(['create', 'store', 'show']);
            Route::resource('company', CompaniesController::class)
                ->parameter('company', 'user')
                ->except(['create', 'store', 'show']);
            Route::post('send-topic', [CustomersController::class, 'sendTopic'])->name('send-topic');
        });
        Route::post('user/{user}/toggle-block', function (User $user) {
            $user->is_blocked = !$user->is_blocked;
            $user->save();
            return redirect()->back();
        })->name('toggle-block');
    });


// Route::group(['prefix' => 'dashboard', 'middleware' => 'auth'], function () {
//     Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
//     Route::get('/admin/create', [AdminController::class, 'create'])->name('admin.create');
//     Route::post('/admin', [AdminController::class, 'store'])->name('admin.store');
//     Route::delete('/admin/{user}', [AdminController::class, 'destroy'])->name('admin.store');
//     Route::get('/admin/{user}', [AdminController::class, 'edit'])->name('admin.edit');
//     Route::put('/admin/{user}', [AdminController::class, 'update'])->name('admin.update');
// });
