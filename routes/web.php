<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Menu; 

/*
|--------------------------------------------------------------------------
| Web Routes - RestoFeasto
|--------------------------------------------------------------------------
*/

// --- 1. Halaman Publik ---
Route::get('/', function () {
    return view('welcome', ['is_logged_in' => Auth::check()]);
})->name('index');

// --- 2. Tampilan Form Login ---
Route::get('/login', function () {
    return view('auth.login', ['role' => 'Pelanggan', 'default_email' => '']);
})->name('login');

Route::get('/login/admin', function () { 
    return view('auth.login', ['role' => 'Admin', 'default_email' => 'admin@restofeasto.com']); 
})->name('login.admin');

Route::get('/login/kasir', function () { 
    return view('auth.login', ['role' => 'Kasir', 'default_email' => 'kasir@restofeasto.com']); 
})->name('login.kasir');

// --- 3. Logika Login Sesuai Ketentuan ---
Route::post('/login', function (Request $request) {
    $email = $request->username;
    $password = $request->password;

    // A. LOGIKA UNTUK ADMIN (Pass: admin123)
    if (str_contains($email, 'admin')) {
        if ($password === "admin123") {
            $user = User::firstOrCreate(
                ['email' => 'admin@restofeasto.com'],
                ['name' => 'Admin Resto', 'password' => bcrypt('admin123'), 'role' => 'admin']
            );
            Auth::login($user);
            return redirect()->route('admin.dashboard');
        }
        return back()->withErrors(['username' => 'Password Admin Salah!']);
    }

    // B. LOGIKA UNTUK KASIR (Pass: kasir123)
    if (str_contains($email, 'kasir')) {
        if ($password === "kasir123") {
            $user = User::firstOrCreate(
                ['email' => 'kasir@restofeasto.com'],
                ['name' => 'Kasir Resto', 'password' => bcrypt('kasir123'), 'role' => 'kasir']
            );
            Auth::login($user);
            return redirect()->route('kasir.dashboard'); 
        }
        return back()->withErrors(['username' => 'Password Kasir Salah!']);
    }

    // C. LOGIKA UNTUK PELANGGAN (Bebas Password)
    $pelanggan = User::firstOrCreate(
        ['email' => 'pelanggan@restofeasto.com'],
        ['name' => 'Pelanggan', 'password' => bcrypt('pelanggan123'), 'role' => 'pelanggan']
    );
    Auth::login($pelanggan);
    return redirect()->route('beranda');

})->name('login.post');

// --- 4. Registrasi ---
Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', function (Request $request) {
    return redirect()->route('login');
});

// --- 5. Area Terproteksi (Middleware Auth) ---
Route::middleware(['auth'])->group(function () {

    // Route Umum Pelanggan
    Route::get('/beranda', function () {
        return view('welcome', ['is_logged_in' => true]);
    })->name('beranda');

    Route::get('/reservasi', function () { return view('reservasi'); })->name('reservasi');
    Route::get('/pembayaran', function () { return view('pembayaran'); })->name('pembayaran');

    // Logout
    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('index');
    })->name('logout');

    // --- 6. GRUP ROUTE ADMIN ---
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', function () {
            // Mengirim data kosong jika model Menu belum siap, agar tidak error
            $menus = class_exists(Menu::class) ? Menu::all() : collect([]);
            return view('admin.index', compact('menus'));
        })->name('dashboard');

        Route::get('/menu/create', function () { return view('admin.create'); })->name('menu.create');
        Route::post('/menu/store', function (Request $request) { return redirect()->route('admin.dashboard'); })->name('menu.store');
        Route::delete('/menu/{id}', function ($id) { return back(); })->name('menu.destroy');
    });

// --- Tutup Grup Middleware Kasir ---
    Route::get('/kasir/dashboard', function () {
        return view('kasir.index');
    })->name('kasir.dashboard');

    // Tambahkan Pembayaran DI DALAM grup auth agar aman
    Route::get('/pembayaran', function () {
        return view('pembayaran');
    })->name('pembayaran');

}); // <--- Ini penutup Route::middleware(['auth'])

// --- 8. Detail Menu (Di luar auth tidak apa-apa) ---
Route::get('/menu/{slug}', function ($slug) {
    $namaMenu = str_replace('-', ' ', $slug); 
    return view('detail-menu', ['nama' => ucwords($namaMenu)]);
});