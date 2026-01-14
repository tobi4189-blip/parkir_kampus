<?php
session_start();
include 'db.php';

// 🔒 Batasi akses hanya untuk admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// 🗑️ Proses hapus user
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);

    $cek = $conn->query("SELECT role FROM users WHERE user_id = $id");
    if ($cek && $cek->num_rows > 0) {
        $row = $cek->fetch_assoc();

        if ($row['role'] == 'user') {
            $conn->query("DELETE FROM transaksi_parkir WHERE id_kendaraan IN (SELECT id_kendaraan FROM kendaraan WHERE user_id = $id)");
            $conn->query("DELETE FROM kendaraan WHERE user_id = $id");

            if ($conn->query("DELETE FROM users WHERE user_id = $id")) {
                echo "<script>alert('User berhasil dihapus!'); window.location='kelola_user.php';</script>";
                exit;
            } else {
                echo "<script>alert('Gagal menghapus user!'); window.location='kelola_user.php';</script>";
                exit;
            }
        } else {
            echo "<script>alert('Tidak dapat menghapus akun admin!'); window.location='kelola_user.php';</script>";
            exit;
        }
    } else {
        echo "<script>alert('User tidak ditemukan!'); window.location='kelola_user.php';</script>";
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Kelola User ⚙️</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* 🌈 Background animasi dua tone biru tua & krem */
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #032a3b, #e5cda7);
            background-size: 300% 300%;
            animation: bgShift 12s ease infinite;
            color: #f7f7f7;
            margin: 0;
            padding: 30px;
        }

        @keyframes bgShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* ====== KONTENER ====== */
        .container {
            max-width: 1100px;
            margin: auto;
            background: rgba(3, 42, 59, 0.92);
            border-radius: 18px;
            padding: 25px 30px;
            border: 2px solid #e5cda7;
            box-shadow: 0 0 25px rgba(229, 205, 167, 0.25);
        }

        h2 {
            text-align: center;
            font-family: 'Orbitron', sans-serif;
            font-size: 28px;
            color: #e5cda7;
            text-shadow: 0 0 10px rgba(229, 205, 167, 0.5);
            margin-bottom: 20px;
            letter-spacing: 2px;
        }

        .top-menu {
            text-align: right;
            margin-bottom: 20px;
        }

        /* ====== TOMBOL ====== */
        .btn {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: scale(1.05);
            box-shadow: 0 0 10px #e5cda7;
        }

        .btn-primary {
            background: #e5cda7;
            color: #032a3b;
        }

        .btn-danger {
            background: #b30000;
            color: #fff;
        }

        /* ====== TABEL ====== */
        .table-card {
            background: rgba(3, 33, 59, 0.7);
            border-radius: 12px;
            padding: 15px 20px;
            border: 1px solid rgba(229, 205, 167, 0.3);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            color: #f7f7f7;
        }

        th, td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        th {
            background: rgba(229, 205, 167, 0.25);
            color: #e5cda7;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 1px;
        }

        tr:hover {
            background: rgba(229, 205, 167, 0.1);
            transition: 0.3s;
        }

        .footer {
            text-align: center;
            color: #e5cda7;
            font-size: 13px;
            margin-top: 25px;
        }

        h3 {
            color: #e5cda7;
            text-align: center;
            font-family: 'Orbitron', sans-serif;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>⚙️ KELOLA USER ADMIN ⚙️</h2>

    <div class="top-menu">
        <a href="dashboard_admin.php" class="btn btn-primary">⬅ Kembali ke Dashboard</a>
    </div>

    <div class="table-card">
        <h3>👥 Daftar Pengguna</h3>

        <table>
            <tr>
                <th>No</th>
                <th>Username</th>
                <th>Role</th>
                <th>Jenis Pengguna</th>
                <th>NIM</th>
                <th>NIP</th>
                <th>Jurusan</th>
                <th>Prodi</th>
                <th>Aksi</th>
            </tr>

            <?php
            $result = $conn->query("SELECT * FROM users WHERE role='user' ORDER BY user_id ASC");
            if ($result && $result->num_rows > 0) {
                $no = 1;
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>{$no}</td>
                            <td>".htmlspecialchars($row['username'])."</td>
                            <td>".htmlspecialchars($row['role'])."</td>
                            <td>".htmlspecialchars($row['jenis_pengguna'])."</td>
                            <td>".htmlspecialchars($row['nim'])."</td>
                            <td>".htmlspecialchars($row['nip'])."</td>
                            <td>".htmlspecialchars($row['jurusan'])."</td>
                            <td>".htmlspecialchars($row['prodi'])."</td>
                            <td>
                                <a href='?hapus={$row['user_id']}' class='btn btn-danger' onclick='return confirm(\"Yakin ingin menghapus user ini?\")'>Hapus</a>
                            </td>
                          </tr>";
                    $no++;
                }
            } else {
                echo "<tr><td colspan='9'>Belum ada user terdaftar.</td></tr>";
            }
            ?>
        </table>
    </div>

    <div class="footer">
        © 2025 Sistem Parkir Kampus — Panel Admin
    </div>
</div>

</body>
</html>
