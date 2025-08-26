<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('halo', 'Halo::index');

// Home Barang
$routes->get('barang', 'Barang::index');
// Halaman Tambah
$routes->get('barang/tambah', 'Barang::tambah');
//Halaman Edit
$routes->get('barang/edit/(:any)', 'Barang::edit/$1');
//insert Data
$routes->post('barang/add', 'Barang::add');
//update Data
$routes->post('barang/update', 'Barang::update');
//Hapus Data
$routes->get('barang/hapus/(:any)', 'Barang::hapus/$1');