<?php
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/', 'Autentifikasi::index');
$routes->get('/autentifikasi', 'Autentifikasi::index');
$routes->post('/autentifikasi', 'Autentifikasi::index');
$routes->get('/autentifikasi/logout', 'Autentifikasi::logout');
$routes->get('/admin', 'Admin::index');
$routes->group('admin', ['filter' => 'auth'], static function ($routes) {
$routes->get('/', 'Admin::index');
});
