<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// === CEK IN ===
if (isset($_POST['cek_in'])) {
    $id_kendaraan = intval($_POST['id_kendaraan']);
    $foto = null;

    if (!empty($_FILES['foto']['name'])) {
        $targetDir = "uploads/";
        if (!file_exists($targetDir)) mkdir($targetDir, 0777, true);
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $fotoName = time() . "_cek_in." . $ext;
        $targetFile = $targetDir . $fotoName;

        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array(strtolower($ext), $allowed)) {
            move_uploaded_file($_FILES["foto"]["tmp_name"], $targetFile);
            $foto = $fotoName;
        }
    }

    $stmt = $conn->prepare("
        INSERT INTO transaksi_parkir (id_kendaraan, waktu_masuk, status, dokumentasi)
        VALUES (?, NOW(), 'masuk', ?)
    ");
    $stmt->bind_param("is", $id_kendaraan, $foto);
    $stmt->execute();
    $id_transaksi = $conn->insert_id;
    $stmt->close();
    header("Location: kartu_parkir.php?id=$id_transaksi");
    exit;
}

// === CEK OUT ===
if (isset($_POST['cek_out'])) {
    $id_transaksi = intval($_POST['id_transaksi']);
    $stmt = $conn->prepare("
        UPDATE transaksi_parkir 
        SET waktu_keluar = NOW(), status = 'keluar' 
        WHERE id_transaksi = ?
    ");
    $stmt->bind_param("i", $id_transaksi);
    $stmt->execute();
    $stmt->close();
    header("Location: kelola_parkir.php?msg=cek_out_berhasil");
    exit;
}

// === HAPUS ===
if (isset($_GET['hapus'])) {
    $id_kendaraan = intval($_GET['hapus']);
    $conn->query("DELETE FROM transaksi_parkir WHERE id_kendaraan = $id_kendaraan");
    $conn->query("DELETE FROM kendaraan WHERE id_kendaraan = $id_kendaraan");
    header("Location: kelola_parkir.php?msg=hapus_berhasil");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Parkir ⚡</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
/* ======== GLOBAL ======== */
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #032A3B, #0d3e50, #032A3B);
    background-size: 300% 300%;
    animation: gradientShift 12s ease infinite;
    color: #E5CDA7;
    margin: 0;
    padding: 30px;
}
@keyframes gradientShift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.container {
    max-width: 1200px;
    margin: auto;
    background: rgba(3,42,59,0.9);
    border: 1px solid #E5CDA7;
    border-radius: 18px;
    box-shadow: 0 0 20px rgba(229,205,167,0.25);
    padding: 25px 30px;
    animation: fadeIn 1s ease forwards;
}

@keyframes fadeIn {
    from {opacity: 0; transform: translateY(20px);}
    to {opacity: 1; transform: translateY(0);}
}

/* ======== TITLE ======== */
h2 {
    text-align: center;
    font-size: 28px;
    color: #E5CDA7;
    text-shadow: 0 0 10px rgba(229,205,167,0.3);
    margin-top: 0;
    letter-spacing: 1px;
}

hr {
    border: 1px solid #E5CDA7;
    margin: 20px 0;
}

/* ======== TOP BAR ======== */
.top-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}
.top-bar a {
    text-decoration: none;
}

/* ======== BUTTONS ======== */
.btn {
    padding: 8px 16px;
    border-radius: 8px;
    border: 1px solid #E5CDA7;
    background: transparent;
    color: #E5CDA7;
    font-weight: bold;
    font-family: 'Poppins', sans-serif;
    cursor: pointer;
    transition: 0.3s ease;
}
.btn:hover {
    background: #E5CDA7;
    color: #032A3B;
    box-shadow: 0 0 10px #E5CDA7;
}
.btn-success { border-color: #00ffaa; color: #00ffaa; }
.btn-success:hover { background: #00ffaa; color: #032A3B; }
.btn-danger { border-color: #ff4d4d; color: #ff4d4d; }
.btn-danger:hover { background: #ff4d4d; color: #fff; }

/* ======== SEARCH BOX ======== */
.search-box {
    display: flex;
    justify-content: center;
    gap: 10px;
    background: rgba(3,42,59,0.6);
    border: 1px solid #E5CDA7;
    border-radius: 12px;
    padding: 12px 20px;
    margin: 20px auto;
    width: fit-content;
    box-shadow: 0 0 10px rgba(229,205,167,0.2);
}
input[type="text"], input[type="file"] {
    padding: 8px 12px;
    border-radius: 6px;
    border: 1px solid #E5CDA7;
    background: #032A3B;
    color: #E5CDA7;
    outline: none;
    font-size: 14px;
}
input[type="text"]:focus {
    border-color: #fff;
    box-shadow: 0 0 6px #E5CDA7;
}

/* ======== TABLE ======== */
table {
    width: 100%;
    border-collapse: collapse;
    border: 2px solid #E5CDA7;
    border-radius: 12px;
    overflow: hidden;
    background: rgba(3,42,59,0.6);
    box-shadow: 0 0 12px rgba(229,205,167,0.15);
    animation: fadeIn 1s ease forwards;
}
th, td {
    border: 1px solid rgba(229,205,167,0.4);
    padding: 10px 12px;
    text-align: center;
    vertical-align: middle;
    color: #E5CDA7;
}
th {
    background: linear-gradient(180deg, #04384A, #032A3B);
    color: #E5CDA7;
    text-transform: uppercase;
    font-size: 13px;
    letter-spacing: 1px;
    font-weight: 600;
}
tr:nth-child(even) {
    background: rgba(229,205,167,0.05);
}
tr:hover {
    background: rgba(229,205,167,0.1);
    transition: 0.3s;
}
img.thumb {
    width: 80px;
    height: 60px;
    object-fit: cover;
    border-radius: 6px;
    border: 1px solid #E5CDA7;
}

/* ======== CARD WRAPPER ======== */
.table-card {
    padding: 20px;
    border: 1px solid #E5CDA7;
    border-radius: 15px;
    background: rgba(3,42,59,0.7);
    box-shadow: inset 0 0 15px rgba(229,205,167,0.1);
}
</style>
</head>

<body>
<div class="container">
    <div class="top-bar">
        <h2>⚡ KELOLA PARKIR ADMIN ⚡</h2>
        <a href="dashboard_admin.php" class="btn">⬅ Kembali ke Dashboard</a>
    </div>

    <div class="search-box">
        <form method="GET">
            <label for="cari">Plat Nomor:</label>
            <input type="text" name="cari" id="cari" placeholder="Masukkan plat nomor..." 
                value="<?= isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : '' ?>">
            <button type="submit" class="btn">Cari</button>
            <a href="kelola_parkir.php" class="btn btn-danger">Reset</a>
        </form>
    </div>

    <div class="table-card">
        <h3 style="text-align:center; color:#E5CDA7; font-family:'Poppins';">🚗 Daftar Kendaraan</h3>
        <table>
            <tr>
                <th>No</th>
                <th>Nama User</th>
                <th>Plat Nomor</th>
                <th>Jenis</th>
                <th>Status</th>
                <th>Masuk</th>
                <th>Keluar</th>
                <th>Dokumentasi</th>
                <th>Aksi</th>
            </tr>

            <?php
            $query = "
                SELECT 
                    k.id_kendaraan, u.username, k.nomor_plat, k.jenis, 
                    tp.id_transaksi, tp.status, tp.waktu_masuk, tp.waktu_keluar, tp.dokumentasi
                FROM kendaraan k
                JOIN users u ON k.user_id = u.user_id
                LEFT JOIN transaksi_parkir tp ON k.id_kendaraan = tp.id_kendaraan
                AND tp.id_transaksi = (
                    SELECT MAX(id_transaksi)
                    FROM transaksi_parkir
                    WHERE id_kendaraan = k.id_kendaraan
                )
            ";

            if (isset($_GET['cari']) && $_GET['cari'] != '') {
                $cari = $conn->real_escape_string($_GET['cari']);
                $query .= " WHERE k.nomor_plat LIKE '%$cari%'";
            }

            $query .= " ORDER BY k.id_kendaraan DESC";
            $result = $conn->query($query);

            if ($result && $result->num_rows > 0) {
                $no = 1;
                while ($row = $result->fetch_assoc()) {
                    $status = strtolower($row['status'] ?? '-');
                    echo "<tr>
                        <td>{$no}</td>
                        <td>" . htmlspecialchars($row['username']) . "</td>
                        <td>" . htmlspecialchars($row['nomor_plat']) . "</td>
                        <td>" . htmlspecialchars($row['jenis']) . "</td>
                        <td>" . htmlspecialchars($status) . "</td>
                        <td>" . htmlspecialchars($row['waktu_masuk'] ?? '-') . "</td>
                        <td>" . htmlspecialchars($row['waktu_keluar'] ?? '-') . "</td>
                        <td>";
                    if (!empty($row['dokumentasi'])) {
                        echo "<img src='uploads/" . htmlspecialchars($row['dokumentasi']) . "' class='thumb'>";
                    } else {
                        echo "-";
                    }
                    echo "</td><td>";

                    if ($status == '-' || $status == 'keluar') {
                        echo "<form method='POST' enctype='multipart/form-data'>
                                <input type='hidden' name='id_kendaraan' value='{$row['id_kendaraan']}'>
                                <input type='file' name='foto' accept='image/*' required><br>
                                <button type='submit' name='cek_in' class='btn btn-success' style='margin-top:5px;'>Cek In</button>
                              </form>";
                    } elseif ($status == 'masuk') {
                        echo "<form method='POST'>
                                <input type='hidden' name='id_transaksi' value='{$row['id_transaksi']}'>
                                <button type='submit' name='cek_out' class='btn btn-danger'>Cek Out</button>
                              </form>";
                    }

                    echo "<a href='kelola_parkir.php?hapus={$row['id_kendaraan']}' 
                            onclick='return confirm(\"Yakin ingin menghapus kendaraan ini?\")' 
                            class='btn btn-danger' style='margin-top:5px; display:inline-block;'>Hapus</a>";

                    echo "</td></tr>";
                    $no++;
                }
            } else {
                echo "<tr><td colspan='9'>Belum ada data kendaraan.</td></tr>";
            }
            ?>
        </table>
    </div>
</div>
</body>
</html>
