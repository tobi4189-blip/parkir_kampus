<?php
session_start();
include 'db.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin - Sistem Parkir</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}
body {
    font-family: 'Montserrat', sans-serif;
    background: linear-gradient(135deg, #032a3b 0%, #021820 100%);
    color: #e5cda7;
    min-height: 100vh;
    line-height: 1.6;
}
.dashboard-container {
    max-width: 1300px;
    margin: 40px auto;
    padding: 40px;
    background: rgba(3, 42, 59, 0.85);
    border-radius: 16px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.4);
    border: 1px solid #e5cda7;
}
.header {
    text-align: center;
    margin-bottom: 40px;
}
.header h1 {
    font-size: 2.5rem;
    font-weight: 700;
    color: #e5cda7;
    text-transform: uppercase;
    letter-spacing: 2px;
}
.welcome-message {
    font-size: 1.1rem;
    color: #e5cda7;
}
.welcome-message b {
    color: #fff;
}

/* Navigasi */
.nav-menu {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 40px;
}
.nav-btn {
    padding: 12px 25px;
    background: #e5cda7;
    color: #032a3b;
    text-decoration: none;
    font-weight: 700;
    border-radius: 8px;
    text-transform: uppercase;
    transition: all 0.3s ease;
}
.nav-btn:hover {
    background: #fff;
    transform: translateY(-3px);
}
.nav-btn.logout {
    background: transparent;
    border: 2px solid #e5cda7;
    color: #e5cda7;
}
.nav-btn.logout:hover {
    background: #e5cda7;
    color: #032a3b;
}

/* Divider */
.divider {
    height: 2px;
    background: linear-gradient(90deg, transparent, #e5cda7, transparent);
    margin: 40px 0;
}

/* Section */
.section-title {
    text-align: center;
    font-size: 1.8rem;
    font-weight: 700;
    color: #e5cda7;
    margin-bottom: 20px;
}

/* Filter */
.filter-container {
    display: flex;
    justify-content: center;
    margin-bottom: 30px;
}
.filter-box {
    background: rgba(2, 24, 32, 0.8);
    padding: 20px 25px;
    border-radius: 10px;
    border: 1px solid #e5cda7;
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}
.filter-box label {
    color: #e5cda7;
    font-weight: 600;
}
.filter-box input[type="date"] {
    padding: 10px 15px;
    border-radius: 6px;
    border: 1px solid #e5cda7;
    background: #032a3b;
    color: #e5cda7;
}
.filter-btn, .reset-btn {
    padding: 10px 18px;
    font-weight: 700;
    border-radius: 6px;
    text-transform: uppercase;
    cursor: pointer;
    transition: 0.3s;
    border: none;
}
.filter-btn {
    background: #e5cda7;
    color: #032a3b;
}
.filter-btn:hover {
    background: #fff;
}
.reset-btn {
    background: transparent;
    color: #e5cda7;
    border: 1px solid #e5cda7;
}
.reset-btn:hover {
    background: #e5cda7;
    color: #032a3b;
}

/* Tabel */
.table-container {
    overflow-x: auto;
    border-radius: 10px;
    border: 1px solid #e5cda7;
}
.data-table {
    width: 100%;
    border-collapse: collapse;
    background: #021820;
    color: #e5cda7;
}
.data-table th {
    background: #032a3b;
    color: #e5cda7;
    text-align: left;
    padding: 14px;
    text-transform: uppercase;
    font-size: 0.9rem;
}
.data-table td {
    padding: 12px;
    border-top: 1px solid rgba(229, 205, 167, 0.2);
}
.data-table tr:nth-child(even) {
    background: rgba(3, 42, 59, 0.6);
}
.data-table tr:hover {
    background: rgba(229, 205, 167, 0.1);
}
.no-data {
    text-align: center;
    padding: 30px;
    color: #e5cda7;
}
</style>
</head>
<body>
<div class="dashboard-container">
    <header class="header">
        <h1>Dashboard Admin</h1>
        <p class="welcome-message">Selamat datang, <b><?php echo htmlspecialchars($_SESSION['username']); ?></b>!</p>
    </header>

    <nav class="nav-menu">
        <a href="dashboard_admin.php" class="nav-btn">Laporan Parkir</a>
        <a href="kelola_parkir.php" class="nav-btn">Kelola Parkir</a>
        <a href="kelola_user.php" class="nav-btn">Kelola User</a>
        <a href="logout.php" class="nav-btn logout">Logout</a>
    </nav>

    <div class="divider"></div>

    <main>
        <section class="content-section">
            <h2 class="section-title">Laporan Parkir Harian</h2>

            <div class="filter-container">
                <div class="filter-box">
                    <form method="GET" style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                        <label for="tanggal">Tanggal:</label>
                        <input type="date" id="tanggal" name="tanggal" value="<?php echo isset($_GET['tanggal']) ? htmlspecialchars($_GET['tanggal']) : ''; ?>">
                        <button type="submit" class="filter-btn">Filter</button>
                        <a href="dashboard_admin.php" class="reset-btn">Reset</a>
                    </form>
                </div>
            </div>

            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama User</th>
                            <th>Jenis Pengguna</th>
                            <th>NIM</th>
                            <th>NIP</th>
                            <th>Jurusan</th>
                            <th>Prodi</th>
                            <th>Plat Nomor</th>
                            <th>Jenis Kendaraan</th>
                            <th>Area Parkir</th>
                            <th>Waktu Masuk</th>
                            <th>Waktu Keluar</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "
                            SELECT tp.id_transaksi, u.username AS nama_user, u.jenis_pengguna,
                                   u.nim, u.nip, u.jurusan, u.prodi,
                                   k.nomor_plat, k.jenis, a.nama_area,
                                   tp.waktu_masuk, tp.waktu_keluar, tp.status
                            FROM transaksi_parkir tp
                            JOIN kendaraan k ON tp.id_kendaraan = k.id_kendaraan
                            JOIN users u ON k.user_id = u.user_id
                            LEFT JOIN area_parkir a ON k.id_area = a.id_area
                        ";
                        if (isset($_GET['tanggal']) && $_GET['tanggal'] != '') {
                            $tanggal = $_GET['tanggal'];
                            $query .= " WHERE DATE(tp.waktu_masuk) = '$tanggal'";
                        }
                        $query .= " ORDER BY tp.waktu_masuk DESC";
                        $result = $conn->query($query);

                        if ($result && $result->num_rows > 0) {
                            $no = 1;
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>
                                    <td>{$no}</td>
                                    <td>".htmlspecialchars($row['nama_user'])."</td>
                                    <td>".htmlspecialchars($row['jenis_pengguna'])."</td>
                                    <td>".htmlspecialchars($row['nim'])."</td>
                                    <td>".htmlspecialchars($row['nip'])."</td>
                                    <td>".htmlspecialchars($row['jurusan'])."</td>
                                    <td>".htmlspecialchars($row['prodi'])."</td>
                                    <td>".htmlspecialchars($row['nomor_plat'])."</td>
                                    <td>".htmlspecialchars($row['jenis'])."</td>
                                    <td>".htmlspecialchars($row['nama_area'])."</td>
                                    <td>".htmlspecialchars($row['waktu_masuk'])."</td>
                                    <td>".htmlspecialchars($row['waktu_keluar'])."</td>
                                    <td>".htmlspecialchars($row['status'])."</td>
                                </tr>";
                                $no++;
                            }
                        } else {
                            echo "<tr><td colspan='13' class='no-data'>Tidak ada data.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>
</body>
</html>
