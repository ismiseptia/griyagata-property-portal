<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --- HALAMAN UTAMA ---
$routes->get('/', 'UserController::index');


// --- AUTHENTICATION (Login, Register, Logout) ---
$routes->group('auth', function($routes) {
    $routes->get('login', 'AuthController::login');                 // Menampilkan form login umum
    $routes->post('login', 'AuthController::login');                // Memproses login
    $routes->post('process-login', 'AuthController::processLogin'); // Proses login dengan Bcrypt
    $routes->get('logout', 'AuthController::logout');
    $routes->get('register', 'AuthController::register');
    $routes->post('register', 'AuthController::register');
});

// Jalur alternatif URL login agar tetap bekerja
$routes->get('admin/login', 'AuthController::login');
$routes->get('owner/login', 'AuthController::login');

// --- RUTE PEMBELI (Dengan Filter) ---
$routes->group('pembeli', ['filter' => 'pembeli'], function($routes) {
    $routes->get('dashboard', 'PembeliController::dashboard');
    $routes->get('favorit', 'PembeliController::favorit');
    $routes->get('keranjang', 'PembeliController::keranjang');
});

// --- RUTE AGEN ---
$routes->group('agen', function($routes) {
    $routes->get('dashboard', 'AgenController::dashboard');
    $routes->get('properti', 'AgenController::listProperti');
    // ... rute agen lainnya ...
});

// --- RUTE ADMIN (GriyaGata - Sudah Dirapikan & Dibuang Duplikatnya) ---
$routes->group('admin', ['filter' => 'admin'], function($routes) {
    
    // Ketika pertama kali login (membuka /admin), langsung jalankan dashboard GriyaGata
    $routes->get('', 'AdminController::index'); 
    $routes->get('dashboard', 'AdminController::index');
    $routes->get('view', 'AdminController::index'); 

    // Kelola Transaksi
    // Rute utama (Sesuai dengan tautan di view premium admin/transactions/...)
    $routes->get('transactions', 'AdminController::transactions');
    $routes->get('transactions/create', 'AdminController::createTransaction');
    $routes->post('transactions/create', 'AdminController::storeTransaction'); 
    $routes->get('transactions/edit/(:num)', 'AdminController::editTransaction/$1');
    $routes->post('transactions/update/(:num)', 'AdminController::updateTransaction/$1');
    $routes->get('transactions/delete/(:num)', 'AdminController::deleteTransaction/$1');
    $routes->get('transactions/export', 'AdminController::exportFinancialReport');
    
    // Kelola Pengeluaran CRUD
    $routes->get('pengeluaran/edit/(:num)', 'AdminController::edit_pengeluaran/$1');
    $routes->post('pengeluaran/update/(:num)', 'AdminController::update_pengeluaran/$1');
    $routes->get('pengeluaran/delete/(:num)', 'AdminController::delete_pengeluaran/$1');
    
    // Rute cadangan / Action form
    $routes->get('create-transaction', 'AdminController::createTransaction');
    $routes->post('create-transaction', 'AdminController::storeTransaction'); 
    $routes->get('edit-transaction/(:num)', 'AdminController::editTransaction/$1');
    $routes->post('update-transaction/(:num)', 'AdminController::updateTransaction/$1');
    $routes->get('delete-transaction/(:num)', 'AdminController::deleteTransaction/$1');
    
    // Kelola User / Agen
    $routes->get('agen', 'AdminController::listAgen');
    $routes->get('pembeli', 'AdminController::listPembeli');
    $routes->get('users', 'AdminController::listPembeli'); 
    $routes->post('users', 'AdminController::storeUser');
    $routes->get('users/detail/(:num)', 'AdminController::editUser/$1');
    $routes->get('users/edit/(:num)', 'AdminController::editUser/$1');
    $routes->post('users/update/(:num)', 'AdminController::updateUser/$1');
    $routes->get('users/delete/(:num)', 'AdminController::deleteUser/$1');
    $routes->get('users/export/excel', 'AdminController::exportExcelUsers');

    // Notifikasi Midtrans untuk Sisi Admin
    $routes->post('payment-notification', 'AdminController::paymentNotification');
});

// --- RUTE OWNER ---
$routes->group('owner', function($routes) {
    $routes->get('', 'Owner::index');
    $routes->get('dashboard', 'Owner::index');
});

// --- FITUR UMUM & TAMBAHAN ---
$routes->get('properti', 'Properti::index');
$routes->get('properti/premium', 'Properti::premiumCatalog', ['filter' => 'premium']);
$routes->get('properti/detail/(:num)', 'Properti::detail/$1', ['filter' => 'premium']);
$routes->get('properti/premium/detail/(:num)', 'Properti::premiumDetail/$1', ['filter' => 'premium']);
$routes->get('pricing', 'PageController::pricing');
$routes->get('kalkulator-kpr', 'PageController::kalkulatorKpr');
$routes->get('kalkulator_kpr', 'PageController::kalkulatorKpr'); 
$routes->get('pasang-iklan', 'PageController::pasangIklan');
$routes->get('pasang_iklan', 'PageController::pasangIklan'); 

// Fitur Konsultasi AI
$routes->get('konsultasi-ai', 'AiController::index');
$routes->post('ai/chat', 'AiController::chat');

// Pembayaran Midtrans (Sisi Pembeli)
$routes->get('payment', 'AdminController::checkout');
$routes->post('admin/payment-notification', 'AdminController::paymentNotification');
// Route untuk Edit Transaksi (Biar gak 404 lagi)
$routes->get('admin/edit-transaction/(:num)', 'AdminController::editTransaction/$1');
$routes->post('admin/update-transaction/(:num)', 'AdminController::updateTransaction/$1');

// Route untuk Pembayaran Midtrans
$routes->get('payment', 'AdminController::checkout');
$routes->get('payment/success', 'AdminController::paymentSuccess');
$routes->post('admin/payment-notification', 'AdminController::paymentNotification');

// Route Pasang Iklan
$routes->get('pasang-iklan', 'PageController::pasangIklan');
$routes->post('pasang-iklan/submit', 'PageController::submitIklan');
$routes->get('pasang_iklan', 'PageController::pasangIklan');
