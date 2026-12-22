-- BACKUP DATABASE: db_pos_minimarket (2026-12-22 15:56:38)
SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS `barang_masuk`;
CREATE TABLE `barang_masuk` (
  `id_masuk` int(11) NOT NULL AUTO_INCREMENT,
  `no_faktur` varchar(50) NOT NULL,
  `tanggal_masuk` date NOT NULL,
  `id_supplier` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_beli` decimal(12,2) NOT NULL,
  `total_biaya` decimal(12,2) NOT NULL,
  `tgl_expired` date DEFAULT NULL,
  `id_user` int(11) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_masuk`),
  KEY `ix_supplier` (`id_supplier`),
  KEY `idx_produk` (`id_produk`),
  KEY `idx_tgl_masuk` (`tanggal_masuk`),
  KEY `fk_barang_masuk_users` (`id_user`),
  CONSTRAINT `fk_barang_masuk_produk` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON UPDATE CASCADE,
  CONSTRAINT `fk_barang_masuk_supplier` FOREIGN KEY (`id_supplier`) REFERENCES `supplier` (`id_supplier`) ON UPDATE CASCADE,
  CONSTRAINT `fk_barang_masuk_users` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

DROP TABLE IF EXISTS `kategori`;
CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(100) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4;

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `keterangan`) VALUES ('1', 'Makanan Ringan /Snack', 'snack');
INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `keterangan`) VALUES ('2', 'Minuman Dingin & Siap Minum', 'dinn');
INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `keterangan`) VALUES ('3', 'Kebutuhan Dapur & Sembako', NULL);
INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `keterangan`) VALUES ('4', 'Perawatan Tubuh (Toiletries))', 'kcn');
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES ('1', '2026-12-08-000001', 'App\\Database\\Migrations\\CreateReturBarangTable', 'default', 'App', '1797236637', '1');
INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES ('2', '2026-12-14-000001', 'App\\Database\\Migrations\\CreateStockOpnameTable', 'default', 'App', '1797237819', '2');
INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES ('3', '2026-12-14-000002', 'App\\Database\\Migrations\\FixReturFakturReferenceColumn', 'default', 'App', '1797239907', '3');
DROP TABLE IF EXISTS `penjualan`;
CREATE TABLE `penjualan` (
  `Id_penjualan` int(11) NOT NULL AUTO_INCREMENT,
  `no_faktur` varchar(50) NOT NULL,
  `tanggal` datetime NOT NULL DEFAULT current_timestamp(),
  `total_kotor` decimal(12,2) NOT NULL DEFAULT 0.00,
  `diskon` decimal(12,2) NOT NULL DEFAULT 0.08,
  `total_bersih` decimal(12,0) NOT NULL DEFAULT 0,
  `uang_bayar` decimal(12,2) NOT NULL DEFAULT 9.00,
  `uang_kembali` decimal(12,2) NOT NULL DEFAULT 8.80,
  `id_user` int(11) NOT NULL,
  PRIMARY KEY (`Id_penjualan`),
  UNIQUE KEY `no_faktur` (`no_faktur`),
  KEY `id_user` (`id_user`),
  CONSTRAINT `penjualan_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4;

INSERT INTO `penjualan` (`Id_penjualan`, `no_faktur`, `tanggal`, `total_kotor`, `diskon`, `total_bersih`, `uang_bayar`, `uang_kembali`, `id_user`) VALUES ('1', 'INV-20261214-0001', '2026-12-14 09:04:40', '4000.00', '0.00', '4000', '5000.00', '1000.00', '2');
INSERT INTO `penjualan` (`Id_penjualan`, `no_faktur`, `tanggal`, `total_kotor`, `diskon`, `total_bersih`, `uang_bayar`, `uang_kembali`, `id_user`) VALUES ('2', 'INV-20261214-0002', '2026-12-14 09:42:19', '52500.00', '0.00', '52500', '60000.00', '7500.00', '3');
INSERT INTO `penjualan` (`Id_penjualan`, `no_faktur`, `tanggal`, `total_kotor`, `diskon`, `total_bersih`, `uang_bayar`, `uang_kembali`, `id_user`) VALUES ('3', 'INV-20261215-0001', '2026-12-15 09:29:31', '35000.00', '0.00', '35000', '50000.00', '15000.00', '2');
INSERT INTO `penjualan` (`Id_penjualan`, `no_faktur`, `tanggal`, `total_kotor`, `diskon`, `total_bersih`, `uang_bayar`, `uang_kembali`, `id_user`) VALUES ('4', 'INV-20261215-0002', '2026-12-15 16:38:58', '21500.00', '0.00', '21500', '30000.00', '8500.00', '4');
DROP TABLE IF EXISTS `penjualan_detail`;
CREATE TABLE `penjualan_detail` (
  `Id_detail` int(11) NOT NULL AUTO_INCREMENT,
  `Id_penjualan` int(11) NOT NULL,
  `Id_produk` int(11) NOT NULL,
  `harga_satuan` decimal(12,2) NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 1,
  `subtotal` decimal(12,2) NOT NULL,
  PRIMARY KEY (`Id_detail`),
  KEY `Id_penjualan` (`Id_penjualan`),
  KEY `Id_produk` (`Id_produk`),
  CONSTRAINT `penjualan_detail_ibfk_1` FOREIGN KEY (`Id_penjualan`) REFERENCES `penjualan` (`Id_penjualan`) ON DELETE CASCADE,
  CONSTRAINT `penjualan_detail_ibfk_2` FOREIGN KEY (`Id_produk`) REFERENCES `produk` (`id_produk`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4;

INSERT INTO `penjualan_detail` (`Id_detail`, `Id_penjualan`, `Id_produk`, `harga_satuan`, `qty`, `subtotal`) VALUES ('1', '1', '3', '4000.00', '1', '4000.00');
INSERT INTO `penjualan_detail` (`Id_detail`, `Id_penjualan`, `Id_produk`, `harga_satuan`, `qty`, `subtotal`) VALUES ('2', '2', '7', '16500.00', '1', '16500.00');
INSERT INTO `penjualan_detail` (`Id_detail`, `Id_penjualan`, `Id_produk`, `harga_satuan`, `qty`, `subtotal`) VALUES ('3', '2', '5', '36000.00', '1', '36000.00');
INSERT INTO `penjualan_detail` (`Id_detail`, `Id_penjualan`, `Id_produk`, `harga_satuan`, `qty`, `subtotal`) VALUES ('4', '3', '6', '17500.00', '2', '35000.00');
INSERT INTO `penjualan_detail` (`Id_detail`, `Id_penjualan`, `Id_produk`, `harga_satuan`, `qty`, `subtotal`) VALUES ('5', '4', '6', '17500.00', '1', '17500.00');
INSERT INTO `penjualan_detail` (`Id_detail`, `Id_penjualan`, `Id_produk`, `harga_satuan`, `qty`, `subtotal`) VALUES ('6', '4', '3', '4000.00', '1', '4000.00');
DROP TABLE IF EXISTS `produk`;
CREATE TABLE `produk` (
  `id_produk` int(11) NOT NULL AUTO_INCREMENT,
  `barcode` varchar(50) NOT NULL,
  `nama_produk` varchar(150) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `harga_beli` decimal(12,2) NOT NULL DEFAULT 0.00,
  `harga_jual` decimal(12,2) NOT NULL DEFAULT 0.00,
  `stok` int(11) NOT NULL DEFAULT 0,
  `satuan` varchar(20) NOT NULL DEFAULT 'Pcs',
  `tgl_expired` date DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_produk`),
  UNIQUE KEY `barcode` (`barcode`),
  KEY `fk_produk_kategori` (`id_kategori`),
  CONSTRAINT `fk_produk_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4;

INSERT INTO `produk` (`id_produk`, `barcode`, `nama_produk`, `id_kategori`, `harga_beli`, `harga_jual`, `stok`, `satuan`, `tgl_expired`, `created_at`, `updated_at`) VALUES ('1', '8992761001018', 'Indomie Goreng Original 85g', '1', '2800.00', '3500.00', '150', 'Bks', NULL, '2026-10-27 15:46:52', '2026-10-27 15:46:52');
INSERT INTO `produk` (`id_produk`, `barcode`, `nama_produk`, `id_kategori`, `harga_beli`, `harga_jual`, `stok`, `satuan`, `tgl_expired`, `created_at`, `updated_at`) VALUES ('2', '8992761002022', 'Indomie Kuah Ayam Bawang 75g', '1', '2600.00', '3300.00', '120', 'Bks', NULL, '2026-10-27 15:46:52', '2026-11-03 16:37:33');
INSERT INTO `produk` (`id_produk`, `barcode`, `nama_produk`, `id_kategori`, `harga_beli`, `harga_jual`, `stok`, `satuan`, `tgl_expired`, `created_at`, `updated_at`) VALUES ('3', '8998866103031', 'Aqua Botol 600ml', '2', '2800.00', '4000.00', '89', 'Btl', '2026-12-28', '2026-10-27 15:46:52', '2026-12-15 16:38:59');
INSERT INTO `produk` (`id_produk`, `barcode`, `nama_produk`, `id_kategori`, `harga_beli`, `harga_jual`, `stok`, `satuan`, `tgl_expired`, `created_at`, `updated_at`) VALUES ('4', '8999999195044', 'Ultra Milk Cokelat 250ml', '2', '5500.00', '7000.00', '50', 'Kotak', NULL, '2026-10-27 15:46:52', '2026-10-27 15:46:52');
INSERT INTO `produk` (`id_produk`, `barcode`, `nama_produk`, `id_kategori`, `harga_beli`, `harga_jual`, `stok`, `satuan`, `tgl_expired`, `created_at`, `updated_at`) VALUES ('5', '8991389221055', 'Minyak Goreng Sania 2 Liter', '3', '31000.00', '36000.00', '24', 'Pch', NULL, '2026-10-27 15:46:52', '2026-12-14 16:42:19');
INSERT INTO `produk` (`id_produk`, `barcode`, `nama_produk`, `id_kategori`, `harga_beli`, `harga_jual`, `stok`, `satuan`, `tgl_expired`, `created_at`, `updated_at`) VALUES ('6', '8993189201066', 'Gula Pasir Gulaku 1kg', '3', '14500.00', '17500.00', '37', 'Bks', NULL, '2026-10-27 15:46:52', '2026-12-15 16:38:58');
INSERT INTO `produk` (`id_produk`, `barcode`, `nama_produk`, `id_kategori`, `harga_beli`, `harga_jual`, `stok`, `satuan`, `tgl_expired`, `created_at`, `updated_at`) VALUES ('7', '8999999551077', 'Pepsodent Pencegah Gigi 190g', '4', '13000.00', '16500.00', '29', 'Pcs', NULL, '2026-10-27 15:46:52', '2026-12-14 16:42:19');
INSERT INTO `produk` (`id_produk`, `barcode`, `nama_produk`, `id_kategori`, `harga_beli`, `harga_jual`, `stok`, `satuan`, `tgl_expired`, `created_at`, `updated_at`) VALUES ('18', '8992857750592', 'OGG', '4', '100.00', '204.00', '80', 'Pcs', NULL, '2026-11-03 16:17:15', '2026-11-03 16:37:54');
INSERT INTO `produk` (`id_produk`, `barcode`, `nama_produk`, `id_kategori`, `harga_beli`, `harga_jual`, `stok`, `satuan`, `tgl_expired`, `created_at`, `updated_at`) VALUES ('21', '8993764166216', 'sabun', '2', '10000.00', '12000.00', '10', 'Pcs', NULL, '2026-11-03 16:30:37', '2026-11-03 16:30:37');
INSERT INTO `produk` (`id_produk`, `barcode`, `nama_produk`, `id_kategori`, `harga_beli`, `harga_jual`, `stok`, `satuan`, `tgl_expired`, `created_at`, `updated_at`) VALUES ('22', '8996879863452', 'q1q1', '2', '1.00', '2.00', '22', 'Pcs', NULL, '2026-11-03 16:41:42', '2026-11-03 16:41:42');
INSERT INTO `produk` (`id_produk`, `barcode`, `nama_produk`, `id_kategori`, `harga_beli`, `harga_jual`, `stok`, `satuan`, `tgl_expired`, `created_at`, `updated_at`) VALUES ('23', '8995765378582', 'terserah', '1', '5000.00', '7000.00', '10', 'Pcs', NULL, '2026-12-15 16:40:37', '2026-12-15 16:40:37');
DROP TABLE IF EXISTS `retur_barang`;
CREATE TABLE `retur_barang` (
  `id_retur` int(11) NOT NULL AUTO_INCREMENT,
  `no_retur` varchar(50) NOT NULL,
  `tanggal_retur` date NOT NULL,
  `jenis_retur` enum('retur_supplier','retur_pelanggan') NOT NULL DEFAULT 'retur_supplier',
  `id_produk` int(11) NOT NULL,
  `id_supplier` int(11) DEFAULT NULL,
  `no_faktur_ref` varchar(50) DEFAULT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_satuan` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_nilai` decimal(12,2) NOT NULL DEFAULT 0.00,
  `alasan` varchar(255) NOT NULL,
  `status` enum('selesai','menunggu_pengganti') NOT NULL DEFAULT 'selesai',
  `id_user` int(11) NOT NULL,
  PRIMARY KEY (`id_retur`),
  UNIQUE KEY `no_retur` (`no_retur`),
  KEY `fk_retur_produk` (`id_produk`),
  KEY `fk_retur_supplier` (`id_supplier`),
  KEY `fk_retur_user` (`id_user`),
  CONSTRAINT `fk_retur_produk` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON UPDATE CASCADE,
  CONSTRAINT `fk_retur_supplier` FOREIGN KEY (`id_supplier`) REFERENCES `supplier` (`id_supplier`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_retur_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;

INSERT INTO `retur_barang` (`id_retur`, `no_retur`, `tanggal_retur`, `jenis_retur`, `id_produk`, `id_supplier`, `no_faktur_ref`, `jumlah`, `harga_satuan`, `total_nilai`, `alasan`, `status`, `id_user`) VALUES ('2', 'RT-20261214-0001', '2026-12-14', 'retur_supplier', '3', '1', NULL, '2', '2800.00', '5600.00', 'digigit dpr', 'menunggu_pengganti', '2');
DROP TABLE IF EXISTS `stock_opname`;
CREATE TABLE `stock_opname` (
  `id_opname` int(11) NOT NULL AUTO_INCREMENT,
  `no_opname` varchar(50) NOT NULL,
  `tanggal_opname` date NOT NULL,
  `id_produk` int(11) NOT NULL,
  `stok_sistem` int(11) NOT NULL DEFAULT 0,
  `stok_fisik` int(11) NOT NULL DEFAULT 0,
  `selisih` int(11) NOT NULL DEFAULT 0,
  `harga_beli` decimal(12,2) NOT NULL DEFAULT 0.00,
  `nilai_selisih` decimal(14,2) NOT NULL DEFAULT 0.00,
  `tgl_expired_baru` date DEFAULT NULL,
  `alasan` varchar(255) NOT NULL,
  `id_user` int(11) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_opname`),
  UNIQUE KEY `no_opname` (`no_opname`),
  KEY `id_produk` (`id_produk`),
  KEY `id_user` (`id_user`),
  KEY `tanggal_opname` (`tanggal_opname`),
  CONSTRAINT `stock_opname_id_produk_foreign` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `stock_opname_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;

INSERT INTO `stock_opname` (`id_opname`, `no_opname`, `tanggal_opname`, `id_produk`, `stok_sistem`, `stok_fisik`, `selisih`, `harga_beli`, `nilai_selisih`, `tgl_expired_baru`, `alasan`, `id_user`, `created_at`, `updated_at`) VALUES ('2', 'SO-20261214-0001', '2026-12-14', '3', '77', '90', '13', '2800.00', '36400.00', '2026-12-28', 'Hilang/Selisih', '2', '2026-12-14 09:38:27', '2026-12-14 09:38:27');
DROP TABLE IF EXISTS `supplier`;
CREATE TABLE `supplier` (
  `id_supplier` int(11) NOT NULL AUTO_INCREMENT,
  `nama_supplier` varchar(100) NOT NULL,
  `alamat_supplier` varchar(255) NOT NULL,
  `no_hp_supplier` varchar(20) DEFAULT NULL,
  `nama_kontak` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_supplier`),
  UNIQUE KEY `alamat_supplier` (`alamat_supplier`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;

INSERT INTO `supplier` (`id_supplier`, `nama_supplier`, `alamat_supplier`, `no_hp_supplier`, `nama_kontak`) VALUES ('1', 'amie', 'padang', '085047604', 'shfeu');
INSERT INTO `supplier` (`id_supplier`, `nama_supplier`, `alamat_supplier`, `no_hp_supplier`, `nama_kontak`) VALUES ('3', 'gina', 'lubay', '093849393', 'sf');
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id_user` int(11) NOT NULL AUTO_INCREMENT,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','kasir','pimpinan') DEFAULT NULL,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4;

INSERT INTO `users` (`id_user`, `nama_lengkap`, `username`, `password`, `role`) VALUES ('1', 'zafran', 'fran', '$argon2id$v=19$m=19456,t=2,p=1$sw7hobTOVzF59QsIA6KsvA$yaqL9WQVtWGYiP+QUb0iwzas6BkBF4JY/faYjtWnKnU', 'admin');
INSERT INTO `users` (`id_user`, `nama_lengkap`, `username`, `password`, `role`) VALUES ('2', 'amir', 'amir', '$2a$12$dZJ8phbhQf1OwHaXuNzwpu5E/JRUcIX3mxisPf8bWi4IIRpB8EHeW', 'admin');
INSERT INTO `users` (`id_user`, `nama_lengkap`, `username`, `password`, `role`) VALUES ('3', 'amie', 'kry', '$2y$10$xi856uBcrAutKUsV58OCkuo6M5K68jsrSGgbnLf9jG8yRJVCIbqke', 'kasir');
INSERT INTO `users` (`id_user`, `nama_lengkap`, `username`, `password`, `role`) VALUES ('4', 'julpa', 'pjl', '$2y$10$..WF7f.xksJjGY24Mf.39uxNzsmgMu0V69IBIpGglrq8hKr1BabiK', 'kasir');
SET FOREIGN_KEY_CHECKS=1;
