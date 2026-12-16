<?php

use App\Http\Controllers\ProducerAwardIntervalController;
use Illuminate\Support\Facades\Route;

Route::get('/producers/award-intervals', ProducerAwardIntervalController::class)
    ->name('producers.award-intervals');
