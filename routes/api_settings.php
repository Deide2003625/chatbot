<?php

use Illuminate\Support\Facades\Route;

// API Routes pour les settings
Route::get('/api/settings/pricing', [App\Http\Controllers\ApiSettingsController::class, 'getPricingConfig']);
Route::get('/api/settings/{key}', [App\Http\Controllers\ApiSettingsController::class, 'getSetting']);
