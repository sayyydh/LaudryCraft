<?php

function db() {
  static $pdo = null;
  if ($pdo !== null) return $pdo;
  try {
    $pdo = new PDO(
      'mysql:host=127.0.0.1;dbname=laundrycraft2;charset=utf8mb4',
      'root',
      '',
      [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
  } catch (Throwable $e) {
    $pdo = false;
  }
  return $pdo;
}

function db_stats() {
  $pdo = db();
  if ($pdo) {
    $today = date('Y-m-d');
    $row = $pdo->query("SELECT
      COALESCE(SUM(CASE WHEN tanggal_masuk = '$today' THEN total_harga ELSE 0 END),0) today_revenue,
      SUM(CASE WHEN status IN ('Proses','Selesai') THEN 1 ELSE 0 END) active,
      SUM(CASE WHEN status='Proses' THEN 1 ELSE 0 END) process,
      SUM(CASE WHEN status='Selesai' THEN 1 ELSE 0 END) completed,
      SUM(CASE WHEN status='Selesai' THEN 1 ELSE 0 END) ready,
      SUM(CASE WHEN status='Sudah Diambil' THEN 1 ELSE 0 END) picked
      FROM transaksi")->fetch();
    $row['customers'] = $pdo->query("SELECT COUNT(*) FROM pelanggan")->fetchColumn();
  } else {
    $row = ['today_revenue'=>2450000,'active'=>24,'process'=>16,'completed'=>8,'ready'=>8,'picked'=>16,'customers'=>128];
  }
  $row['ring'] = $row['active'] ? min(100, round(($row['completed'] / $row['active']) * 100)) : 0;
  return $row;
}

function db_recent_transactions() {
  $pdo = db();
  if ($pdo) {
    $stmt = $pdo->query("SELECT t.*, p.nama, l.nama_layanan,
      CONCAT('LC-', LPAD(t.id_transaksi,4,'0')) nota
      FROM transaksi t JOIN pelanggan p ON p.id_pelanggan=t.id_pelanggan
      JOIN layanan l ON l.id_layanan=t.id_layanan
      ORDER BY t.id_transaksi DESC LIMIT 6");
    return $stmt->fetchAll();
  }
  return [
    ['nota'=>'LC-0082','nama'=>'Mira Kusuma','nama_layanan'=>'Cuci Setrika','tanggal_masuk'=>'2026-11-29','total_harga'=>42000,'status'=>'Proses'],
    ['nota'=>'LC-0081','nama'=>'Andra Wijaya','nama_layanan'=>'Express','tanggal_masuk'=>'2026-11-29','total_harga'=>65000,'status'=>'Selesai'],
    ['nota'=>'LC-0080','nama'=>'Siska Putri','nama_layanan'=>'Cuci Kering','tanggal_masuk'=>'2026-11-28','total_harga'=>35000,'status'=>'Sudah Diambil'],
    ['nota'=>'LC-0079','nama'=>'Raka Maulana','nama_layanan'=>'Cuci Setrika','tanggal_masuk'=>'2026-11-28','total_harga'=>52000,'status'=>'Selesai'],
  ];
}

function db_revenue_chart() {
  $pdo = db();
  if ($pdo) {
    $rows = $pdo->query("SELECT DATE(tanggal_masuk) tanggal, SUM(total_harga) total
      FROM transaksi WHERE tanggal_masuk >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
      GROUP BY DATE(tanggal_masuk) ORDER BY tanggal")->fetchAll();
  } else {
    $rows = [
      ['tanggal'=>'2026-11-23','total'=>1850000], ['tanggal'=>'2026-11-24','total'=>2200000],
      ['tanggal'=>'2026-11-25','total'=>1950000], ['tanggal'=>'2026-11-26','total'=>2680000],
      ['tanggal'=>'2026-11-27','total'=>2310000], ['tanggal'=>'2026-11-28','total'=>2920000],
      ['tanggal'=>'2026-11-29','total'=>2450000],
    ];
  }
  return $rows;
}

function db_customers() {
  $pdo = db();
  if (!$pdo) return [
    ['id_pelanggan'=>1,'nama'=>'Mira Kusuma','alamat'=>'Jl. Melati No. 14','no_hp'=>'0812-4455-9012'],
    ['id_pelanggan'=>2,'nama'=>'Andra Wijaya','alamat'=>'Jl. Cendana 28','no_hp'=>'0813-7788-1221'],
    ['id_pelanggan'=>3,'nama'=>'Siska Putri','alamat'=>'Jl. Kenanga No. 6','no_hp'=>'0821-5566-3004'],
  ];
  return $pdo->query("SELECT * FROM pelanggan ORDER BY id_pelanggan DESC")->fetchAll();
}

function db_services() {
  $pdo = db();
  if (!$pdo) return [
    ['id_layanan'=>1,'nama_layanan'=>'Cuci Kering','harga_per_kg'=>5000,'deskripsi'=>'Cuci bersih, kering, dan dilipat'],
    ['id_layanan'=>2,'nama_layanan'=>'Cuci Setrika','harga_per_kg'=>7000,'deskripsi'=>'Cuci, kering, setrika rapi'],
    ['id_layanan'=>3,'nama_layanan'=>'Express','harga_per_kg'=>10000,'deskripsi'=>'Selesai dalam 6 jam'],
  ];
  return $pdo->query("SELECT * FROM layanan ORDER BY id_layanan")->fetchAll();
}
