    <?php

    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\ProductController;
    use App\Http\Controllers\Auth\LoginController;
    // Note: You may need to create and import a UserController later for /admin/users

    // --- PUBLIC ROUTES ---
    Route::get('/', function () {
        return view('shop.index');
    });
    Route::get('/produk', function () {
        return view('shop.product');
    });
    Route::get('/keranjang', function () {
        return view('shop.cart');
    });

    // --- AUTHENTICATION ROUTES ---
    // Tampilkan form login
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    // Proses login
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // --- AUTHENTICATED USER ROUTES (Requires login only) ---
    // Route untuk Halaman Profile (bisa diakses oleh semua user yang sudah login)
    Route::middleware('auth')->group(function () {
        Route::get('/profile', function () {
            // Ganti dengan: return view('shop.profile');
            return 'Halaman Profile Pribadi (TODO: Buat view shop/profile.blade.php)';
        })->name('profile');
    });

    // --- ADMIN ROUTES (Requires login AND admin role) ---
    Route::middleware(['auth', 'admin'])->group(function () {
        // Manajemen Produk
        Route::resource('products', ProductController::class);

        // Manajemen Pengguna/Role
        Route::get('/admin/users', function () {
            // Ganti dengan: return view('admin.users.index'); atau controller method
            return 'Halaman Manajemen Pengguna/Role (TODO: Buat view admin/users/index.blade.php)';
        })->name('admin.users.index');
    });
