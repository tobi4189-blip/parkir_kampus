<?php
session_start();
include 'db.php';

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Proses simpan kendaraan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $no_polisi = trim($_POST['no_polisi']);
    $jenis = trim($_POST['jenis']);
    $merek = trim($_POST['merek']);
    $warna = trim($_POST['warna']);
    $lokasi = trim($_POST['lokasi']);
    $dokumentasi = "";

    // Proses upload dokumentasi
    if (!empty($_FILES['dokumentasi']['name'])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir);
        $file_name = time() . "_" . basename($_FILES["dokumentasi"]["name"]);
        $target_file = $target_dir . $file_name;

        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($imageFileType, $allowed_types)) {
            if (move_uploaded_file($_FILES["dokumentasi"]["tmp_name"], $target_file)) {
                $dokumentasi = $file_name;
            }
        }
    }

    // Simpan ke database
    $stmt = $conn->prepare("INSERT INTO kendaraan (user_id, no_polisi, jenis, merek, warna, lokasi, dokumentasi, status)
                            VALUES (?, ?, ?, ?, ?, ?, ?, 'Tersedia')");
    $stmt->bind_param("issssss", $user_id, $no_polisi, $jenis, $merek, $warna, $lokasi, $dokumentasi);

    if ($stmt->execute()) {
        echo "<script>alert('Kendaraan berhasil didaftarkan!'); window.location='dashboard_user.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan kendaraan.');</script>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kendaraan</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; margin: 0; padding: 20px; }
        h2 { color: #333; }
        form { background: white; padding: 20px; border-radius: 8px; max-width: 500px; margin: auto; }
        input, select { width: 100%; padding: 8px; margin: 6px 0; }
        button { background: #007bff; color: white; border: none; padding: 10px; cursor: pointer; width: 100%; border-radius: 5px; }
        button:hover { background: #0056b3; }
        a { text-decoration: none; color: #007bff; }
    </style>
</head>
<body>

<h2>Tambah Kendaraan Baru</h2>
<a href="dashboard_user.php">⬅ Kembali ke Dashboard</a>
<br><br>

<form method="POST" enctype="multipart/form-data">
    <label>No. Polisi:</label>
    <input type="text" name="no_polisi" required>

    <label>Jenis Kendaraan:</label>
    <select name="jenis" required>
        <option value="">-- Pilih Jenis --</option>
        <option value="Motor">Motor</option>
        <option value="Mobil">Mobil</option>
    </select>

    <label>Merek:</label>
    <input type="text" name="merek" required>

    <label>Warna:</label>
    <input type="text" name="warna" required>

    <label>Lokasi Parkir:</label>
    <select name="lokasi" required>
        <option value="">-- Pilih Lokasi --</option>
        <option value="A">Area A</option>
        <option value="B">Area B</option>
        <option value="C">Area C</option>
        <option value="D">Area D</option>
        <option value="E">Area E</option>
    </select>

    <label>Dokumentasi Kendaraan (Foto):</label>
    <input type="file" name="dokumentasi" accept="image/*">

    <button type="submit">Simpan Kendaraan</button>
</form>

</body>
</html>
