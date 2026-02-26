<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\FedaPayController;

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.perform');
Route::post('/login', [AuthController::class, 'login'])->name('login.perform');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Password Reset Routes
|--------------------------------------------------------------------------
*/
Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ForgotPasswordController::class, 'reset'])->name('password.update');

/*
|--------------------------------------------------------------------------
| Admin Routes (auth + admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/clients', [AdminController::class, 'createClient'])->name('admin.clients.create');
    Route::delete('/clients/{id}', [AdminController::class, 'deleteClient'])->name('admin.clients.delete');
    
    // API Keys management
    Route::get('/api-keys/{id}', [AdminController::class, 'getClientApiKeys'])->name('admin.api-keys.get');
    Route::post('/api-keys', [AdminController::class, 'updateClientApiKeys'])->name('admin.api-keys.update');
    
    // Pricing management
    Route::post('/pricing/update', [AdminController::class, 'updatePricing'])->name('admin.pricing.update');
});

/*
|--------------------------------------------------------------------------
| Client Routes (auth + client)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'client'])->prefix('client')->group(function () {
    Route::get('/dashboard', [ClientController::class, 'index'])->name('client.dashboard');
    
    // FedaPay payment routes (nouvelles routes avec contrôleur dédié)
    Route::post('/fedapay/webhook', [FedaPayController::class, 'webhook'])->name('client.fedapay.webhook');
    Route::post('/fedapay/callback', [FedaPayController::class, 'callback'])->name('client.fedapay.callback');
    Route::get('/fedapay/success', [FedaPayController::class, 'success'])->name('client.fedapay.success');
    Route::get('/fedapay/cancel', [FedaPayController::class, 'cancel'])->name('client.fedapay.cancel');
    
    // Anciennes routes gardées pour compatibilité
    Route::post('/fedapay/create', [ClientController::class, 'createFedaPayTransaction'])->name('client.fedapay.create');
    
    // Gestion des transactions
    Route::delete('/transactions/{id}', [ClientController::class, 'deleteTransaction'])->name('client.transactions.delete');

    // Base de connaissances
    Route::post('/knowledge/save', [ClientController::class, 'saveKnowledge'])->name('client.knowledge.save');
    Route::post('/knowledge/upload', [ClientController::class, 'uploadFile'])->name('client.knowledge.upload');
    Route::delete('/knowledge/{id}', [ClientController::class, 'deleteKnowledge'])->name('client.knowledge.delete');

    // Profil client
    Route::post('/profile', [ClientController::class, 'updateProfile'])->name('client.profile.update');
});

/*
|--------------------------------------------------------------------------
| Public Chatbot Widget Routes
|--------------------------------------------------------------------------
| Ces routes sont accessibles sans authentification pour le widget JS
*/
Route::post('/chatbot/reply', [ChatbotController::class, 'reply'])
    ->name('chatbot.reply');

// API Settings routes (accessibles sans auth pour le widget)
Route::get('/api/settings/pricing', [App\Http\Controllers\ApiSettingsController::class, 'getPricingConfig']);
Route::get('/api/settings/{key}', [App\Http\Controllers\ApiSettingsController::class, 'getSetting']);
