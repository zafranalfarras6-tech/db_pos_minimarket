<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 *
 */

$routes->get('login', 'Auth::login');
$routes->post('login/proses', 'Auth::prosesLogin');
$routes->get('logout', 'Auth::logout');


$routes->group('',['filter'=> 'auth'],static function($routes){


$routes->get('/', 'Home::index');
$routes->get('home', 'Home::index');
$routes->get('tentang', 'Tentang::index');

$routes->get('/', 'Kategori::index');
$routes->get('kategori', 'Kategori::index');

$routes->get('kategori/tambah', 'Kategori::tambah');
$routes->post('kategori/simpan', 'Kategori::simpan');
$routes->get('kategori/edit/(:num)', 'Kategori::edit/$1');

$routes->post('kategori/update/(:num)', 'Kategori::update/$1');
$routes->get('kategori/hapus/(:num)', 'Kategori::hapus/$1');

$routes->get('produk', 'Produk::index');

$routes->get('produk/tambah', 'Produk::tambah');

$routes->post('produk/simpan', 'Produk::simpan');
$routes->get('produk/edit/(:num)', 'Produk::edit/$1');
$routes->post('produk/update/(:num)', 'Produk::update/$1');
$routes->get('produk/hapus/(:num)', 'Produk::hapus/$1');

$routes->get('supplier', 'Supplier::index');
$routes->get('supplier/tambah', 'Supplier::tambah', ['filter' => 'auth:admin']);
$routes->post('supplier/simpan', 'Supplier::simpan', ['filter' => 'auth:admin']);
$routes->get('supplier/edit/(:num)', 'Supplier::edit/$1', ['filter' => 'auth:admin']);
$routes->post('supplier/update/(:num)', 'Supplier::update/$1', ['filter' => 'auth:admin']);
$routes->post('supplier/hapus/(:num)', 'Supplier::hapus/$1', ['filter' => 'auth:admin']);

$routes->get('user', 'User::index', ['filter' => 'auth:admin']);
$routes->get('user/tambah', 'User::tambah', ['filter' => 'auth:admin']);
$routes->post('user/simpan', 'User::simpan', ['filter' => 'auth:admin']);
$routes->get('user/edit/(:num)', 'User::edit/$1', ['filter' => 'auth:admin']);
$routes->post('user/update/(:num)', 'User::update/$1', ['filter' => 'auth:admin']);
$routes->post('user/hapus/(:num)', 'User::hapus/$1', ['filter' => 'auth:admin']);

$routes->get('kasir', 'Kasir::index');
$routes->post('kasir/tambah-item', 'Kasir::tambahItem');
$routes->post('kasir/update-item/(:num)', 'Kasir::updateItem/$1');
$routes->post('kasir/hapus-item/(:num)', 'Kasir::hapusItem/$1');
$routes->post('kasir/reset', 'Kasir::resetCart');
$routes->post('kasir/bayar', 'Kasir::prosesBayar');
$routes->get('kasir/struk/(:num)', 'Kasir::struk/$1');
$routes->get('kasir/riwayat', 'Kasir::riwayat');

$routes->get('laporan', 'Laporan::index', ['filter' => 'auth:admin']);
$routes->get('laporan/penjualan', 'Laporan::penjualan', ['filter' => 'auth:admin']);
$routes->get('laporan/penjualan/detail/(:num)', 'Laporan::detailAjax/$1', ['filter' => 'auth:admin']);
$routes->get('laporan/penjualan/cetak', 'Laporan::cetakPenjualan', ['filter' => 'auth:admin']);
$routes->get('laporan/penjualan/export-excel', 'Laporan::exportExcel', ['filter' => 'auth:admin']);

$routes->get('transaksi/retur', 'Retur::index');
$routes->get('transaksi/retur/detail/(:num)', 'Retur::detailAjax/$1');
$routes->get('transaksi/retur/tambah', 'Retur::tambah');
$routes->post('transaksi/retur/simpan', 'Retur::simpan');
$routes->get('transaksi/retur/selesai/(:num)', 'Retur::tandaiSelesai/$1', ['filter' => 'auth:admin']);
$routes->get('transaksi/retur/hapus/(:num)', 'Retur::hapus/$1', ['filter' => 'auth:admin']);



$routes->get('transaksi/stock-opname', 'StockOpname::index');
$routes->get('transaksi/stock-opname/detail/(:num)', 'StockOpname::detailAjax/$1');
$routes->get('transaksi/stock-opname/tambah', 'StockOpname::tambah', ['filter' => 'auth:admin']);
$routes->post('transaksi/stock-opname/simpan', 'StockOpname::simpan', ['filter' => 'auth:admin']);
$routes->post('transaksi/stock-opname/hapus/(:num)', 'StockOpname::hapus/$1', ['filter' => 'auth:admin']);


$routes->get('pengaturan', 'Pengaturan::index', ['filter' => 'auth:admin']);
$routes->post('pengaturan/simpan', 'Pengaturan::simpan', ['filter' => ['auth:admin', 'csrf']]);

$routes->get('backup', 'Backup::index', ['filter' => 'auth:admin']);
$routes->post('backup/buat', 'Backup::buat', ['filter' => ['auth:admin', 'csrf']]);
$routes->get('backup/download/(:any)', 'Backup::download/$1', ['filter' => 'auth:admin']);
$routes->get('backup/hapus/(:any)', 'Backup::hapus/$1', ['filter' => 'auth:admin']);

});
