<?php
session_start();
include 'db.php';

// Pastikan hanya admin yang bisa menghapus
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    echo "<script>alert('Akses ditolak!'); window.location='login.php';</script>";
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "DELETE FROM users WHERE id = $id";

    if ($conn->query($sql)) {
        echo "<script>alert('User berhasil dihapus!'); window.location='kelola_user.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus user!'); window.location='kelola_user.php';</script>";
    }
} else {
    echo "<script>alert('ID user tidak ditemukan!'); window.location='kelola_user.php';</script>";
}
?>
