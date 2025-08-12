<?php
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Autentifikasi::index');
$routes->get('/autentifikasi', 'Autentifikasi::index');
$routes->post('/autentifikasi', 'Autentifikasi::index');
$routes->get('/autentifikasi/logout', 'Autentifikasi::logout');
$routes->get('/admin', 'Admin::index');
$routes->group('admin', ['filter' => 'auth'], static function ($routes) {
$routes->get('/', 'Admin::index');
$routes->get('/autentifikasi/registrasi', 'Autentifikasi::registrasi');
$routes->post('/autentifikasi/simpanRegistrasi', 'Autentifikasi::simpanRegistrasi');
$routes->get('/user', 'User::index');
$routes->get('/user/edit', 'User::edit');
$routes->post('/user/update', 'User::update');
$routes->get('/user', 'User::index');
$routes->get('/user/edit', 'User::edit');
$routes->post('/user/update', 'User::update');
$routes->get('/user/anggota', 'User::anggota');
$routes->get('/user/hapus/(:num)', 'User::hapus/$1');
$routes->get('/buku', 'Buku::index');
$routes->get('/buku/tambah', 'Buku::tambah');
$routes->post('/buku/simpan', 'Buku::simpan');
$routes->get('/buku/edit/(:num)', 'Buku::edit/$1');
$routes->post('/buku/update/(:num)', 'Buku::update/$1');
$routes->get('/buku/hapus/(:num)', 'Buku::hapus/$1');
$routes->get('/kategori', 'Kategori::index');
$routes->post('/kategori/tambah', 'Kategori::tambah');
$routes->get('/kategori/hapus/(:num)', 'Kategori::hapus/$1');
$routes->get('/booking', 'Booking::index');
$routes->get('/booking/tambah', 'Booking::form');
$routes->get('/booking/tambah/(:num)', 'Booking::tambah/$1');
$routes->get('/booking/hapus/(:num)', 'Booking::hapus/$1');
});

