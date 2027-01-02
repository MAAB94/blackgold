<?php

use App\Http\Controllers\CvSubmissionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ManpowerRequestController;
use App\Http\Controllers\RigInquiryController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::post('/request-manpower', [ManpowerRequestController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('manpower.store');

Route::post('/submit-cv', [CvSubmissionController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('cv.store');

Route::view('/manpower-recruitment', 'pages.manpower', ['site' => config('blackgold'), 'mp' => config('bg-manpower')])
    ->name('manpower');

Route::view('/training/asp-csp-exam-preparation', 'pages.asp-csp', ['site' => config('blackgold')])
    ->name('training.asp-csp');

Route::view('/training/pmp-exam-preparation', 'pages.pmp', ['site' => config('blackgold')])
    ->name('training.pmp');

// Keep the old WordPress address working for Google and existing links.
Route::permanentRedirect(
    '/associate-safety-professional-asp-and-certified-safety-professional-csp-exam-preparation',
    '/training/asp-csp-exam-preparation'
);

Route::view('/alliance', 'pages.alliance', ['site' => config('blackgold')])
    ->name('alliance');

Route::view('/services', 'pages.services', ['site' => config('blackgold'), 'catalog' => config('bg-services')])
    ->name('services');

Route::view('/markets', 'pages.markets', ['site' => config('blackgold')])
    ->name('markets');

Route::view('/privacy-policy', 'pages.privacy', ['site' => config('blackgold')])
    ->name('privacy');

Route::view('/rig-hub', 'pages.rig-hub', ['site' => config('blackgold'), 'hub' => config('bg-rig-hub')])
    ->name('rig-hub');

Route::post('/rig-hub/list-rig', [RigInquiryController::class, 'owner'])
    ->middleware('throttle:10,1')
    ->name('rig-hub.owner');

Route::post('/rig-hub/charter', [RigInquiryController::class, 'charter'])
    ->middleware('throttle:10,1')
    ->name('rig-hub.charter');
