<?php
include 'db.php';
session_start();

$id_kendaraan = $_POST['id_kendaraan'];
$waktu_masuk = date('Y-m-d H:i:s');

// Simpan ke tabel transaksi_parkir
$query = "INSERT INTO transaksi_parkir (id_kendaraan, waktu_masuk, status)
          VALUES ('$id_kendaraan', '$waktu_masuk', 'Masuk')";
$conn->query($query);

// Ambil ID transaksi terakhir
$id_transaksi = $conn->insert_id;

// Arahkan langsung ke halaman kartu parkir
header("Location: kartu_parkir.php?id=$id_transaksi");
exit;
?>
