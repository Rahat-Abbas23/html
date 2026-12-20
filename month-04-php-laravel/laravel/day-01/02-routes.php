<?php
// Laravel Day 1, routes. Learning copy for routes/web.php.
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});

// One line creates index, create, store, show, edit, update, destroy.
Route::resource('students', StudentController::class);
