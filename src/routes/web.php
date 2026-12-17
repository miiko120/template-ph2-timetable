<?php

use App\Http\Controllers\TimetableController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/entries', [TimetableEntryController::class, 'index']);

Route::get('/timetable', [TimetableController::class, 'index']);