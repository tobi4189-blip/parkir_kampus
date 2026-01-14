<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Ambil data pengguna
$userData = $conn->query("SELECT * FROM users WHERE user_id=$user_id")->fetch_assoc();

// Ambil daftar area parkir
$areaList = $conn->query("SELECT * FROM area_parkir ORDER BY kelompok, nama_area");

// Tambah kendaraan
if (isset($_POST['tambah_kendaraan'])) {
    $plat = strtoupper(trim($conn->real_escape_string($_POST['plat'])));
    $jenis = $conn->real_escape_string($_POST['jenis']);
    $id_area = intval($_POST['id_area']);

    $cekKendaraan = $conn->query("SELECT * FROM kendaraan WHERE user_id = $user_id");
    if ($cekKendaraan->num_rows > 0) {
        echo "<script>window.location='dashboard_user.php?msg=limit';</script>";
    } else {
        $cekPlatGlobal = $conn->query("SELECT * FROM kendaraan WHERE nomor_plat='$plat'");
        if ($cekPlatGlobal->num_rows > 0) {
            echo "<script>alert('❌ Plat nomor ini sudah digunakan oleh pengguna lain!');</script>";
        } else {
            $conn->query("INSERT INTO kendaraan (nomor_plat, jenis, pemilik, user_id, id_area)
                          VALUES ('$plat', '$jenis', '$username', $user_id, $id_area)");
            echo "<script>alert('✅ Kendaraan berhasil ditambahkan!'); window.location='dashboard_user.php';</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard User - Sistem Parkir Kampus</title>
<style>
/* === ANIMASI LATAR === */
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 40px 10px;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    color: #EFCDA7;

    background: linear-gradient(270deg, #032a3b, #0a3f5c, #05202d);
    background-size: 600% 600%;
    animation: bgMove 20s ease infinite;
}

@keyframes bgMove {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* === KONTEN UTAMA === */
.container {
    background-color: rgba(3, 42, 59, 0.92);
    border: 2px solid #EFCDA7;
    border-radius: 16px;
    box-shadow: 0 0 25px rgba(239, 205, 167, 0.3);
    width: 95%;
    max-width: 950px;
    padding: 30px;
}

/* === TEKS === */
h2, h3 {
    text-align: center;
    color: #EFCDA7;
    margin: 10px 0 20px;
    font-weight: 700;
    letter-spacing: 1px;
}
p, label, th, td {
    color: #EFCDA7;
    font-weight: 500;
}

/* === TOP BAR === */
.top-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
}
.profile-menu {
    position: relative;
    display: inline-block;
}
.profile-btn {
    background-color: #EFCDA7;
    color: #032a3b;
    padding: 8px 15px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.3s;
}
.profile-btn:hover {
    background-color: #fff;
    color: #032a3b;
    transform: scale(1.05);
}
.dropdown-content {
    display: none;
    position: absolute;
    right: 0;
    background-color: #032a3b;
    min-width: 180px;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.4);
    z-index: 10;
}
.dropdown-content a {
    color: #EFCDA7;
    padding: 10px 15px;
    text-decoration: none;
    display: block;
}
.dropdown-content a:hover {
    background-color: #0a3f5c;
}
.profile-menu:hover .dropdown-content {
    display: block;
}

/* === CARD === */
.card {
    background-color: rgba(5, 32, 45, 0.95);
    border: 1px solid #EFCDA7;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 0 10px rgba(239, 205, 167, 0.2);
}

/* === FORM === */
form {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: center;
    justify-content: center;
}
input, select, button {
    background: #032a3b;
    color: #EFCDA7;
    border: 1px solid #EFCDA7;
    border-radius: 5px;
    padding: 8px 10px;
    outline: none;
    transition: all 0.2s;
}
input:focus, select:focus {
    box-shadow: 0 0 8px rgba(239, 205, 167, 0.6);
}
button {
    background-color: #EFCDA7;
    color: #032a3b;
    font-weight: 700;
    cursor: pointer;
}
button:hover {
    background-color: #fff;
    transform: scale(1.03);
}

/* === TABLE === */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}
th, td {
    border: 1px solid #EFCDA7;
    padding: 10px;
    text-align: center;
}
th {
    background-color: #032a3b;
}
tr:nth-child(even) {
    background-color: #0a3f5c;
}

/* === BOX PERINGATAN === */
.warning-box {
    background: rgba(239, 205, 167, 0.1);
    border: 1px solid #EFCDA7;
    color: #EFCDA7;
    padding: 10px;
    border-radius: 8px;
    margin-top: 15px;
    text-align: center;
}

/* === RESPONSIVE === */
@media screen and (max-width: 768px) {
    form { flex-direction: column; align-items: stretch; }
    .top-bar { flex-direction: column; gap: 10px; }
}
</style>
</head>
<body>

<div class="container">
    <div class="top-bar">
        <h2>Selamat Datang, <?= htmlspecialchars($username) ?> 👋</h2>
        <div class="profile-menu">
            <button class="profile-btn">👤 Profil</button>
            <div class="dropdown-content">
                <a href="ubah_password.php">Ubah Password</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>

    <hr style="border: none; border-top: 1px solid #EFCDA7;">

    <div class="card">
        <h3>👤 Profil Pengguna</h3>
        <p><b>Jenis Pengguna:</b> <?= ucfirst($userData['jenis_pengguna']) ?></p>
        <?php if ($userData['jenis_pengguna'] == 'mahasiswa'): ?>
            <p><b>NIM:</b> <?= htmlspecialchars($userData['nim']) ?></p>
            <p><b>Jurusan:</b> <?= htmlspecialchars($userData['jurusan']) ?></p>
            <p><b>Prodi:</b> <?= htmlspecialchars($userData['prodi']) ?></p>
        <?php else: ?>
            <p><b>NIP:</b> <?= htmlspecialchars($userData['nip']) ?></p>
            <p><b>Jurusan:</b> <?= htmlspecialchars($userData['jurusan']) ?></p>
        <?php endif; ?>
    </div>

    <div class="card">
        <h3>Tambah Kendaraan</h3>
        <form method="POST">
            <label>Nomor Plat:</label>
            <input type="text" name="plat" required>
            <label>Jenis:</label>
            <select name="jenis" required>
                <option value="motor">Motor</option>
                <option value="mobil">Mobil</option>
            </select>
            <label>Area Parkir:</label>
            <select name="id_area" required>
                <option value="">-- Pilih Area Parkir --</option>
                <?php while($a = $areaList->fetch_assoc()): ?>
                    <option value="<?= $a['id_area'] ?>">
                        <?= htmlspecialchars($a['nama_area']) ?> (<?= htmlspecialchars($a['kelompok']) ?>)
                    </option>
                <?php endwhile; ?>
            </select>
            <button type="submit" name="tambah_kendaraan">Tambah</button>
        </form>

        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'limit'): ?>
        <div class="warning-box">
            ⚠️ Anda hanya dapat mendaftarkan 1 kendaraan per akun.
        </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <h3>🚗 Daftar Kendaraan Anda</h3>
        <table>
            <tr>
                <th>No</th>
                <th>Plat Nomor</th>
                <th>Jenis</th>
                <th>Area Parkir</th>
            </tr>
            <?php
            $data = $conn->query("
                SELECT k.*, a.nama_area, a.kelompok
                FROM kendaraan k
                LEFT JOIN area_parkir a ON k.id_area = a.id_area
                WHERE k.user_id=$user_id
            ");
            $no = 1;
            if ($data->num_rows > 0) {
                while ($d = $data->fetch_assoc()) {
                    echo "<tr>
                        <td>$no</td>
                        <td>".htmlspecialchars($d['nomor_plat'])."</td>
                        <td>".htmlspecialchars($d['jenis'])."</td>
                        <td>".htmlspecialchars($d['nama_area'])." (".htmlspecialchars($d['kelompok']).")</td>
                    </tr>";
                    $no++;
                }
            } else {
                echo "<tr><td colspan='4'>Belum ada kendaraan terdaftar.</td></tr>";
            }
            ?>
        </table>
    </div>
</div>
</body>
</html>
