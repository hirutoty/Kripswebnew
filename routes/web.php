<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use App\Models\Product;
use App\Http\Controllers\ProfileController as UserProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\AdministrationController;
use App\Http\Controllers\OperatorController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\FinancialReportController;
use App\Http\Controllers\Admin\UserActivityController;
use App\Http\Controllers\Admin\AdminTeamController;

use App\Http\Controllers\CartController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Api\LocationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Static and public routes
Route::get('/', function () {
    $products = Product::all();
    return view('welcome', ['products' => $products]);
})->name('home');

Route::get('/search', [ProductController::class, 'search'])->name('search');

Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/team', [TeamController::class, 'index'])->name('team');

// Cart Routes
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add', [CartController::class, 'add'])->name('add');
    Route::post('/update', [CartController::class, 'update'])->name('update');
    Route::post('/remove', [CartController::class, 'remove'])->name('remove');
    Route::get('/buy-now/{product_id}', [CartController::class, 'buyNow'])->name('buy-now');
});

// Notification Routes
Route::prefix('notifications')->name('notifications.')->middleware('auth')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::post('/clear', [NotificationController::class, 'clear'])->name('clear');
    Route::post('/delete-selected', [NotificationController::class, 'deleteSelected'])->name('delete');
});

// Main authenticated routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware('verified')->name('dashboard');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/place-order', [CheckoutController::class, 'placeOrder'])->name('checkout.place-order');

    Route::get('/profile', [UserProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [UserProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [UserProfileController::class, 'destroy'])->name('profile.destroy');

        // Route::post('/roles/switch', [RoleController::class, 'switch'])->name('roles.switch'); // Controller not found
});

// Role-specific routes
Route::middleware(['auth', 'role:ADMIN|PENGIRIM'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('delivery', [DeliveryController::class, 'index'])->name('delivery.index');
    Route::get('delivery/{order}/edit', [DeliveryController::class, 'edit'])->name('delivery.edit');
    Route::put('delivery/{order}', [DeliveryController::class, 'update'])->name('delivery.update');
    Route::delete('delivery/{order}', [DeliveryController::class, 'destroy'])->name('delivery.destroy');
});

Route::middleware(['auth', 'role:ADMINISTRASI'])->group(function () {
    Route::get('/administration', [AdministrationController::class, 'index'])->name('administration.index');
});

Route::middleware(['auth', 'role:OPERATOR'])->group(function () {
    Route::get('/operator', [OperatorController::class, 'index'])->name('operator.index');
});

Route::middleware(['auth', 'role:ADMIN'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('products', ProductController::class);
    Route::get('profile', [AdminProfileController::class, 'index'])->name('profile.index');
    Route::resource('team', AdminTeamController::class);

    // Order Routes
    Route::resource('orders', OrderController::class)->only([
        'index', 'edit', 'update'
    ]);
    Route::post('orders/send-to-shipping', [OrderController::class, 'sendToShipping'])->name('orders.sendToShipping');

        Route::get('package-status', [PackageStatusController::class, 'index'])->name('packagestatus.index');

    // Financial Transactions
    Route::delete('financial-transactions/bulk-delete', [FinancialReportController::class, 'bulkDestroy'])->name('financial-transactions.bulk-delete');
    Route::post('financial-transactions/pdf', [FinancialReportController::class, 'generatePDF'])->name('financial-transactions.pdf');
    Route::resource('financial-transactions', FinancialReportController::class)->names('financial-transactions');

    // User Activity
    Route::get('user-activity', [UserActivityController::class, 'index'])->name('user-activity');
    Route::get('user-activity/pdf', [UserActivityController::class, 'generatePDF'])->name('user-activity.pdf');
});



// Temp route to clear notifications - will be removed
Route::get('/temp-clear-notifications', function() {
    session()->forget('notifications');
    return 'Notifications cleared. You can now remove this route.';
});

// Auth routes
require __DIR__.'/auth.php';