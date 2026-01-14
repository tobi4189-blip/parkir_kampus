<?php
session_start();
include 'db.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_kendaraan = intval($_POST['id_kendaraan']);

    // Pastikan kendaraan milik user
    $cek = $conn->query("
        SELECT id_kendaraan 
        FROM kendaraan 
        WHERE id_kendaraan = $id_kendaraan 
        AND user_id = $user_id
    ");

    if ($cek->num_rows == 0) {
        echo "<script>alert('Kendaraan tidak valid!');</script>";
    } else {
        // ✅ PANGGIL STORED PROCEDURE
        if (mysqli_query($conn, "CALL sp_cek_in($id_kendaraan)")) {
            mysqli_next_result($conn); // wajib
            echo "<script>
                alert('Parkir masuk berhasil!');
                window.location='dashboard_user.php';
            </script>";
        } else {
            echo "<script>alert('Gagal parkir masuk!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Parkir Masuk</title>
</head>
<body>

<h3>Pilih Kendaraan Anda</h3>

<form method="POST">
    <select name="id_kendaraan" required>
        <option value="">-- Pilih Kendaraan --</option>
        <?php
        $data = $conn->query("
            SELECT id_kendaraan, nomor_plat, jenis 
            FROM kendaraan 
            WHERE user_id = $user_id
        ");
        while ($d = $data->fetch_assoc()) {
            echo "<option value='{$d['id_kendaraan']}'>
                    {$d['nomor_plat']} ({$d['jenis']})
                  </option>";
        }
        ?>
    </select>

    <br><br>
    <button type="submit">Parkir Masuk</button>
</form>

</body>
</html>

