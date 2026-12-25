<?php

use App\Http\Controllers\PostbackController;
use Illuminate\Support\Facades\Route;

// Vendors' shops report sales here: /api/postback?key=...&click_id=...&order_id=...&amount=...
Route::match(['get', 'post'], '/postback', PostbackController::class)->middleware('throttle:120,1')->name('postback');
