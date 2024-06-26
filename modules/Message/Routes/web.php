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

// Route::prefix('message')->group(function() {
//     Route::get('/', 'MessageController@index');
// });

use Illuminate\Support\Facades\Route;
use Modules\Message\Http\Controllers\Admin\GroupController;
use Modules\Message\Http\Controllers\Admin\MessageController;
use Modules\Message\Http\Controllers\Admin\MessageTemplateController;

Route::prefix('dashboard')->name('dashboard.messages-')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::resource('template', MessageTemplateController::class)->except('show', 'create');
        Route::resource('group', GroupController::class)->except('show');
        Route::resource('message', MessageController::class)->except('show', 'create', 'edit', 'update')->parameter('customer-message', 'message');

        Route::get('/send-message-to-excel-users', [MessageController::class, 'sendMessageToExcelUsers'])->name('message.excel-users');
        Route::post('/messages/send-message-to-user', [MessageController::class, 'sendToSingleUser'])->name('send_message_to_user');
        Route::post('/messages/send-message-to-file-user', [MessageController::class, 'sendToOthers'])->name('send_message_to_file_users');
        Route::post('/messages/users/data', [GroupController::class, 'users'])->name('users.data');
    });
