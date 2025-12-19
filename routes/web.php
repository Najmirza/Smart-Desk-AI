<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register']);
    
    // Password Reset Routes
    Route::get('forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::post('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/dashboard', function () {
    // Redirect admins and agents to agent dashboard
    if (auth()->user()->hasRole(['admin', 'support-manager', 'support-agent'])) {
        return redirect()->route('agent.dashboard');
    }
    
    // Regular customers see the customer dashboard
    return view('dashboard');
})->middleware('auth')->name('dashboard');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
    
    // Knowledge Base Management
    Route::resource('kb', \App\Http\Controllers\Admin\KnowledgeBaseController::class);

    // SLA Policies
    Route::resource('sla', \App\Http\Controllers\Admin\SlaPolicyController::class);
});

Route::resource('tickets', \App\Http\Controllers\TicketController::class)->middleware('auth');
Route::post('tickets/{ticket}/reply', [\App\Http\Controllers\TicketController::class, 'storeMessage'])->name('tickets.reply')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
});

// Agent Routes
Route::middleware(['auth', 'role:admin,support-manager,support-agent'])->prefix('agent')->name('agent.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Agent\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/tickets', [\App\Http\Controllers\Agent\DashboardController::class, 'allTickets'])->name('tickets.index');
    
    // Ticket Management (status, assignment, internal notes)
    Route::post('/tickets/{ticket}/status', [\App\Http\Controllers\TicketController::class, 'updateStatus'])->name('tickets.status');
    Route::post('/tickets/{ticket}/assign', [\App\Http\Controllers\TicketController::class, 'assign'])->name('tickets.assign');
    Route::post('/tickets/{ticket}/note', [\App\Http\Controllers\TicketController::class, 'addInternalNote'])->name('tickets.note');
    
    // AI Features
    Route::post('/tickets/{ticket}/ai-reply', [\App\Http\Controllers\TicketController::class, 'generateAiReply'])->name('tickets.ai-reply');

    // Performance
    Route::get('/performance', [\App\Http\Controllers\Agent\PerformanceController::class, 'index'])->name('performance');
});

// Help Center (Public/Auth)
// Help Center (Public/Auth)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/help-center', [\App\Http\Controllers\HelpCenterController::class, 'index'])->name('help-center.index');
    Route::get('/help-center/{slug}', [\App\Http\Controllers\HelpCenterController::class, 'show'])->name('help-center.show');
});

// AI Chatbot (Phase 7)
Route::middleware(['auth'])->group(function () {
    Route::get('/ai-chat', [\App\Http\Controllers\AiChatController::class, 'index'])->name('ai-chat.index');
    Route::post('/ai-chat/send', [\App\Http\Controllers\AiChatController::class, 'sendMessage'])->name('ai-chat.send');
    Route::post('/ai-chat/clear', [\App\Http\Controllers\AiChatController::class, 'clearChat'])->name('ai-chat.clear');
});

// Language Switcher Route
Route::get('lang/{locale}', [App\Http\Controllers\LanguageController::class, 'switch'])->name('lang.switch');

