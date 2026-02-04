<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GroupController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Optional HTML pages for forms (these can use JS to call the API endpoints below)
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');

// API authentication routes (token-based, Sanctum)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Dashboard page (public GET route - page loads, JavaScript handles auth)
Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

// Group detail page (public GET route - page uses server-side data)
Route::get('/groups/{group}', [GroupController::class, 'show'])->name('groups.show');

// Payment gateway page (accessible with token via JavaScript)
Route::get('/payments/gateway/{expenseSplit}', [\App\Http\Controllers\PaymentController::class, 'showPaymentGateway'])->name('payments.gateway');

// Protected API routes - require Sanctum authentication via Authorization: Bearer <TOKEN>
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/api/user', [AuthController::class, 'getUser'])->name('api.user');
    Route::put('/api/user', [AuthController::class, 'updateProfile'])->name('api.user.update');
    Route::delete('/api/user', [AuthController::class, 'deleteAccount'])->name('api.user.delete');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Group routes
    Route::get('/api/users', [\App\Http\Controllers\GroupController::class, 'getUsers'])->name('api.users');
    Route::post('/api/groups', [\App\Http\Controllers\GroupController::class, 'create'])->name('api.groups.create');
    Route::get('/api/groups', [\App\Http\Controllers\GroupController::class, 'index'])->name('api.groups.index');
    
    // Expense routes
    Route::post('/api/expenses', [\App\Http\Controllers\ExpenseController::class, 'store'])->name('api.expenses.create');
    Route::get('/api/expenses/user', [\App\Http\Controllers\ExpenseController::class, 'getUserExpenses'])->name('api.expenses.user');
    Route::get('/api/expenses/received', [\App\Http\Controllers\ExpenseController::class, 'getReceivedPayments'])->name('api.expenses.received');
    Route::post('/api/expenses/splits/{split}/pay', [\App\Http\Controllers\ExpenseController::class, 'markAsPaid'])->name('api.expenses.split.pay');
    
    // Payment routes (Razorpay)
    Route::post('/api/payments/create-order', [\App\Http\Controllers\PaymentController::class, 'createOrder'])->name('api.payments.create-order');
    Route::post('/api/payments/verify', [\App\Http\Controllers\PaymentController::class, 'verifyPayment'])->name('api.payments.verify');
    Route::get('/api/payments/{paymentId}/status', [\App\Http\Controllers\PaymentController::class, 'getPaymentStatus'])->name('api.payments.status');
});
