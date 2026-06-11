<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('api/surat-masuk', 'Api\SuratMasukController::index');
$routes->post('api/surat-masuk', 'Api\SuratMasukController::create');
$routes->post('api/surat-masuk/update/(:num)', 'Api\SuratMasukController::updateDisposisi/$1');
$routes->get('api/logs', 'Api\SuratMasukController::getLogs');
$routes->get('api/surat-keluar', 'Api\SuratKeluarController::index');
$routes->post('api/surat-keluar', 'Api\SuratKeluarController::create');

// ==========================================
// RUTE AUTENTIKASI (PUBLIK)
// ==========================================
$routes->get('/', 'Auth::index'); // Biar pas buka localhost:5050 langsung dilempar ke login
$routes->get('/login', 'Auth::index');
$routes->post('/login/attempt', 'Auth::attemptLogin');
$routes->get('/logout', 'Auth::logout');
$routes->get('/benerin-password', 'Auth::perbaiki_password');

// ==========================================
// RUTE TERPROTEKSI (WAJIB LOGIN)
// ==========================================
// Semua rute di dalem grup ini bakal dicegat sama filter authGuard
$routes->group('', ['filter' => 'authGuard'], function($routes) {
    
    $routes->get('/dashboard', 'Dashboard::index');
    $routes->get('dashboard', 'Dashboard::index', ['filter' => 'authGuard']);
    $routes->get('surat-masuk', 'Dashboard::surat_masuk', ['filter' => 'authGuard']);
    $routes->get('surat-keluar', 'Dashboard::surat_keluar', ['filter' => 'authGuard']);
    $routes->get('settings', 'Dashboard::settings', ['filter' => 'authGuard']);
    
    // Kalau lo punya halaman lain yang butuh login, masukin ke dalem grup ini juga
    // $routes->get('/profile', 'Profile::index'); 
});