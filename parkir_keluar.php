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
    $id_transaksi = intval($_POST['id_transaksi']);

    // 1️⃣ Pastikan transaksi milik user & masih parkir
    $cek = $conn->query("
        SELECT t.id_transaksi
        FROM transaksi_parkir t
        JOIN kendaraan k ON t.id_kendaraan = k.id_kendaraan
        WHERE t.id_transaksi = $id_transaksi
        AND k.user_id = $user_id
        AND t.status = 'masuk'
    ");

    if ($cek->num_rows == 0) {
        echo "<script>alert('Transaksi tidak valid!');</script>";
    } else {

        // 2️⃣ PANGGIL STORED PROCEDURE CEK OUT
        if (mysqli_query($conn, "CALL sp_cek_out($id_transaksi)")) {
            mysqli_next_result($conn); // WAJIB

            echo "<script>
                alert('Parkir keluar berhasil!');
                window.location='dashboard_user.php';
            </script>";
        } else {
            echo "<script>alert('Gagal parkir keluar!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Parkir Keluar</title>
</head>
<body>

<h3>Pilih Kendaraan Keluar</h3>

<form method="POST">
    <select name="id_transaksi" required>
        <option value="">-- Pilih Kendaraan --</option>
        <?php
        $sql = "
            SELECT t.id_transaksi, k.nomor_plat 
            FROM transaksi_parkir t
            JOIN kendaraan k ON t.id_kendaraan = k.id_kendaraan
            WHERE k.user_id = $user_id
            AND t.status = 'masuk'
        ";
        $data = $conn->query($sql);

        while ($d = $data->fetch_assoc()) {
            echo "<option value='{$d['id_transaksi']}'>
                    {$d['nomor_plat']}
                  </option>";
        }
        ?>
    </select>

    <br><br>
    <button type="submit">Parkir Keluar</button>
</form>

</body>
</html>
