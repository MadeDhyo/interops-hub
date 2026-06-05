<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('api/surat-masuk', 'Api\SuratMasukController::index');
$routes->post('api/surat-masuk', 'Api\SuratMasukController::create');
$routes->post('api/surat-masuk/update/(:num)', 'Api\SuratMasukController::updateDisposisi/$1');
$routes->get('api/logs', 'Api\SuratMasukController::getLogs');
$routes->get('api/surat-keluar', 'Api\SuratKeluarController::index');
$routes->post('api/surat-keluar', 'Api\SuratKeluarController::create');
$routes->get('/', 'Dashboard::index');
