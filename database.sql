CREATE DATABASE IF NOT EXISTS laundrycraft2 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE laundrycraft2;

CREATE TABLE pelanggan (
  id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  alamat TEXT NOT NULL,
  no_hp VARCHAR(20) NOT NULL
);

CREATE TABLE layanan (
  id_layanan INT AUTO_INCREMENT PRIMARY KEY,
  nama_layanan VARCHAR(100) NOT NULL,
  harga_per_kg DECIMAL(12,2) NOT NULL,
  deskripsi TEXT
);

CREATE TABLE transaksi (
  id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
  id_pelanggan INT NOT NULL,
  id_layanan INT NOT NULL,
  tanggal_masuk DATE NOT NULL,
  tanggal_selesai DATE,
  berat DECIMAL(8,2) NOT NULL,
  total_harga DECIMAL(12,2) NOT NULL,
  status ENUM('Proses','Selesai','Sudah Diambil') DEFAULT 'Proses',
  FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan),
  FOREIGN KEY (id_layanan) REFERENCES layanan(id_layanan)
);

CREATE TABLE user (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','kasir','pelanggan') DEFAULT 'kasir'
);

INSERT INTO layanan (nama_layanan,harga_per_kg,deskripsi) VALUES
('Cuci Kering',5000,'Cuci bersih, kering, dan dilipat'),
('Cuci Setrika',7000,'Cuci, kering, setrika rapi'),
('Express',10000,'Selesai dalam 6 jam');

INSERT INTO pelanggan (nama,alamat,no_hp) VALUES
('Mira Kusuma','Jl. Melati No. 14','081244559012'),
('Andra Wijaya','Jl. Cendana 28','081377881221'),
('Siska Putri','Jl. Kenanga No. 6','082155663004');

INSERT INTO user (username,password,role) VALUES
('admin','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin');
