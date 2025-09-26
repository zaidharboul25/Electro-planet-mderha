<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\ProductController as ClientProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController as ClientOrderController;
use App\Http\Controllers\PaymentController as ClientPaymentController;
use App\Http\Controllers\ClientController as ClientProfileController;
use App\Http\Controllers\ClientDashboardController;

// Page d'accueil
Route::get('/', [HomeController::class, 'index'])->name('home');

// Routes d'authentification
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Routes publiques du côté client
Route::get('/produits', [ClientProductController::class, 'index'])->name('products.index');
Route::get('/produits/{id}', [ClientProductController::class, 'show'])->name('products.show');

// Routes du panier (pas d'authentification requise pour voir le panier)
Route::get('/panier', [CartController::class, 'index'])->name('cart.index');
Route::post('/panier/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/panier/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/panier/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/panier/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::get('/cart/count', function() {
    return response()->json(['count' => \App\Http\Controllers\CartController::getCartCount()]);
})->name('cart.count');

// Routes protégées par authentification client
Route::middleware('isClient')->group(function () {
    // Dashboard client
    Route::get('/client/dashboard', [ClientDashboardController::class, 'index'])->name('client.dashboard');
    
    // Commandes
    Route::get('/client/commandes', [ClientOrderController::class, 'index'])->name('orders.index');
    Route::get('/client/commandes/{id}', [ClientOrderController::class, 'show'])->name('orders.show');
    Route::post('/commande/create', [ClientOrderController::class, 'store'])->name('order.store');
    
    // Paiement
    Route::get('/paiement/{orderId}', [ClientPaymentController::class, 'create'])->name('payment.create');
    Route::post('/paiement/process/{orderId}', [ClientPaymentController::class, 'process'])->name('payment.process');
    Route::get('/paiement/success/{paymentId}', [ClientPaymentController::class, 'success'])->name('payment.success');
    Route::get('/paiement/failed/{paymentId}', [ClientPaymentController::class, 'failed'])->name('payment.failed');
    
    // Profil client
    Route::get('/client/profil', [ClientProfileController::class, 'profile'])->name('client.profile');
    Route::get('/client/profil/edit', [ClientProfileController::class, 'edit'])->name('client.profile.edit');
    Route::patch('/client/profil/update', [ClientProfileController::class, 'update'])->name('client.profile.update');
});

// Dashboard (protégé par authentification)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
});

// Routes Admin
Route::prefix('admin')->name('admin.')->group(function () {
    // Authentification Admin
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login']);
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    
    // Routes protégées par middleware isAdmin
    Route::middleware(['auth', 'isAdmin'])->group(function () {
        // Dashboard Admin
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        
        // Gestion des Produits
        Route::resource('products', ProductController::class);
        
        // Gestion des Catégories
        Route::resource('categories', CategoryController::class);
        
        // Gestion des Clients
        Route::get('clients', [ClientController::class, 'index'])->name('clients.index');
        Route::get('clients/{client}', [ClientController::class, 'show'])->name('clients.show');
        Route::patch('clients/{client}/toggle-status', [ClientController::class, 'toggleStatus'])->name('clients.toggle-status');
        
        // Gestion des Commandes
        Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('orders/filter', [OrderController::class, 'filter'])->name('orders.filter');
        Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
        Route::get('orders/{order}/invoice', [OrderController::class, 'generateInvoice'])->name('orders.invoice');
        Route::get('orders/{order}/email', [OrderController::class, 'showEmailForm'])->name('orders.email-form');
        Route::post('orders/{order}/email', [OrderController::class, 'sendEmail'])->name('orders.send-email');
        
        // Gestion des Paiements
        Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');
        Route::get('payments/filter', [PaymentController::class, 'filter'])->name('payments.filter');
        Route::get('payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');
        Route::patch('payments/{payment}/status', [PaymentController::class, 'updateStatus'])->name('payments.update-status');
        Route::post('payments/{payment}/validate', [PaymentController::class, 'validatePayment'])->name('payments.validate');
        Route::post('payments/{payment}/refund', [PaymentController::class, 'refundPayment'])->name('payments.refund');
        Route::post('payments/{payment}/send-email', [PaymentController::class, 'sendEmail'])->name('payments.send-email');
    });
});
