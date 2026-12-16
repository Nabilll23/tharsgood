
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;

// HALAMAN UTAMA
Route::get('/', function (\Illuminate\Http\Request $request) {
    $query = Product::with('category')
        ->where('is_active', true);

    if ($request->filled('q')) {
        $search = $request->q;

        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
        });
    }

    if ($request->filled('kategori')) {
        $query->where('category_id', $request->kategori);
    }

    $products = $query->latest()->take(8)->get();

    $categories = Category::withCount('products')
        ->orderBy('id')
        ->get();

    return view('welcome', compact('products', 'categories'));
});

// LOGIN DAN REGISTER
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);
});

// HALAMAN YANG HARUS LOGIN
Route::middleware('auth')->group(function () {

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // DASHBOARD ADMIN
    Route::get('/dashboard', function () {
        $products = Product::with('category')->latest()->get();
        $orders = Order::latest()->get();

        return view('dashboard.index', compact('products', 'orders'));
    })->middleware('admin')->name('dashboard');

    // ADMIN
    Route::middleware('admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            // KATEGORI
            Route::resource('categories', CategoryController::class);

            // PRODUK
            Route::resource('products', ProductController::class);

            // PESANAN MASUK
            Route::get('/orders', [AdminOrderController::class, 'index'])
                ->name('orders.index');

            // UPDATE STATUS PESANAN
            Route::patch('/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])
                ->name('orders.status');

            // UPDATE STATUS PEMBAYARAN
            Route::patch('/orders/{id}/payment', [AdminOrderController::class, 'updatePayment'])
                ->name('orders.payment');

            // PENGELOLAAN PENGIRIMAN
            Route::get('/shipping', [AdminOrderController::class, 'shipping'])
                ->name('shipping.index');
        });

    // KERANJANG
    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/cart/add/{product}', [CartController::class, 'add'])
        ->name('cart.add');

    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])
        ->name('cart.remove');

    // CHECKOUT
    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');

    // DETAIL PESANAN PELANGGAN
    Route::get('/orders/{id}', [OrderController::class, 'show'])
        ->name('orders.show');
});
