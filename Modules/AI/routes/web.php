<?php

use Illuminate\Support\Facades\Route;
use Modules\AI\app\Http\Controllers\AIController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// // Root → Admin login
// Route::get('/', function () {
//     return redirect('/admin/auth/login');
// });

// // REQUIRED: home route (GLOBAL)
// Route::get('/home', function () {
//     return redirect('/admin/dashboard');
// })->name('home');

// // Optional: make /login work
// Route::get('/login', function () {
//     return redirect('/admin/auth/login');
// });



// AI module routes
Route::group([], function () {
    Route::resource('ai', AIController::class)->names('ai');
});
