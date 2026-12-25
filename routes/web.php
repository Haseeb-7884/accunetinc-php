<?php

use App\Http\Controllers\AssistantController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CheckerController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DealController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\HelpDeskController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InsightController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ToolController;
use App\Http\Controllers\TrackController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/assistant', AssistantController::class)->name('assistant');

// Old addresses that changed when VoIP was retired and Microsoft 365 was added.
Route::permanentRedirect('/services/google-workspace', '/services/google-workspace-microsoft-365');
Route::permanentRedirect('/services/microsoft-365', '/services/google-workspace-microsoft-365');
Route::permanentRedirect('/services/voip-telephony', '/#services');
Route::permanentRedirect('/insights/is-your-internet-ready-for-voip', '/insights/google-workspace-or-microsoft-365');

Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');
Route::post('/services/{slug}', [ServiceController::class, 'store'])->name('services.store');

Route::permanentRedirect('/tools', '/tools/system-check');
Route::get('/tools/system-check', [ToolController::class, 'systemCheck'])->name('tools.system');
Route::get('/tools/{checker}-check', [ToolController::class, 'checker'])->whereIn('checker', ['website', 'email', 'cloud'])->name('tools.checker');
Route::post('/check/website', [CheckerController::class, 'website'])->name('check.website');
Route::post('/check/email', [CheckerController::class, 'email'])->name('check.email');
Route::post('/check/cloud', [CheckerController::class, 'cloud'])->name('check.cloud');

Route::get('/insights', [InsightController::class, 'index'])->name('insights.index');
Route::get('/insights/{slug}', [InsightController::class, 'show'])->name('insights.show');
Route::get('/faq', FaqController::class)->name('faq');

Route::get('/help-desk', [HelpDeskController::class, 'show'])->name('help-desk');
Route::post('/help-desk', [HelpDeskController::class, 'store'])->name('help-desk.store');
Route::get('/book', [BookingController::class, 'show'])->name('book');
Route::post('/book', [BookingController::class, 'store'])->name('book.store');
Route::get('/track', [TrackController::class, 'show'])->name('track');
Route::get('/track/lookup', [TrackController::class, 'lookup'])->name('track.lookup');
Route::post('/track/pay-choice', [TrackController::class, 'payChoice'])->name('track.pay-choice');

Route::get('/deals', [DealController::class, 'index'])->name('deals');
Route::get('/go/{code}', [DealController::class, 'go'])->name('deals.go');
Route::get('/partners', [PartnerController::class, 'show'])->name('partners');
Route::post('/partners', [PartnerController::class, 'store'])->name('partners.store');

require __DIR__.'/dashboard.php';
