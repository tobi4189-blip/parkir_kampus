<?php
include 'db.php';

if (!isset($_GET['id'])) {
    die("ID transaksi tidak ditemukan!");
}

$id = intval($_GET['id']);

$query = "
    SELECT tp.id_transaksi, tp.waktu_masuk, tp.status, tp.dokumentasi,
           u.username, u.jenis_pengguna, u.nim, u.nip, u.jurusan, u.prodi,
           k.nomor_plat, k.jenis,
           a.nama_area
    FROM transaksi_parkir tp
    JOIN kendaraan k ON tp.id_kendaraan = k.id_kendaraan
    JOIN users u ON k.user_id = u.user_id
    LEFT JOIN area_parkir a ON k.id_area = a.id_area
    WHERE tp.id_transaksi = $id
";

$result = $conn->query($query);
if (!$result || $result->num_rows == 0) {
    die("Data tidak ditemukan.");
}
$data = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu Parkir Kampus</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0b1b3a 0%, #1c2b4a 100%);
            color: #f8e6c2;
            margin: 0;
            padding: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            animation: fadeIn 1s ease-in-out;
        }

        .card {
            width: 470px;
            background: linear-gradient(145deg, #fdfbf6, #f4efe8);
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.4);
            border: 2px solid #c6a34f;
            text-align: center;
            animation: slideUp 1s ease;
        }

        h2 {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            font-weight: 700;
            color: #0b1b3a;
            margin-bottom: 15px;
            letter-spacing: 1px;
        }

        hr {
            border: none;
            height: 2px;
            background: linear-gradient(to right, #c6a34f, #0b1b3a, #c6a34f);
            margin: 25px 0;
            border-radius: 2px;
        }

        table {
            width: 100%;
            margin-top: 15px;
            border-collapse: collapse;
        }

        td {
            padding: 10px 0;
            font-size: 15px;
            color: #222;
        }

        td:first-child {
            font-weight: 600;
            color: #0b1b3a;
            width: 42%;
            text-align: left;
        }

        td:last-child {
            text-align: left;
            color: #333;
        }

        img {
            width: 100%;
            max-width: 320px;
            border-radius: 12px;
            margin-top: 25px;
            border: 3px solid #c6a34f;
            box-shadow: 0 8px 20px rgba(0,0,0,0.25);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        img:hover {
            transform: scale(1.05);
            box-shadow: 0 12px 30px rgba(198,163,79,0.6);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.98); }
            to { opacity: 1; transform: scale(1); }
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media print {
            body { background: #fff; color: #000; }
            .card { box-shadow: none; border: 1px solid #000; }
            img:hover { transform: none; box-shadow: none; }
        }
    </style>
</head>
<body onload="window.print()">

<div class="card">
    <h2>KARTU PARKIR KAMPUS</h2>
    <hr>
    <table>
        <tr><td>Nama</td><td>: <?= htmlspecialchars($data['username']) ?></td></tr>
        <tr><td>Jenis Pengguna</td><td>: <?= htmlspecialchars($data['jenis_pengguna']) ?></td></tr>
        <tr><td>NIM / NIP</td><td>: <?= htmlspecialchars($data['nim'] ?: $data['nip']) ?></td></tr>
        <tr><td>Jurusan</td><td>: <?= htmlspecialchars($data['jurusan']) ?></td></tr>
        <tr><td>Prodi</td><td>: <?= htmlspecialchars($data['prodi']) ?></td></tr>
        <tr><td>Plat Nomor</td><td>: <?= htmlspecialchars($data['nomor_plat']) ?></td></tr>
        <tr><td>Jenis Kendaraan</td><td>: <?= htmlspecialchars($data['jenis']) ?></td></tr>
        <tr><td>Area Parkir</td><td>: <?= htmlspecialchars($data['nama_area'] ?? '-') ?></td></tr>
        <tr><td>Waktu Masuk</td><td>: <?= htmlspecialchars($data['waktu_masuk']) ?></td></tr>
    </table>

    <?php if (!empty($data['dokumentasi'])): ?>
        <img src="uploads/<?= htmlspecialchars($data['dokumentasi']) ?>" alt="Foto Cek In">
    <?php endif; ?>
</div>

</body>
</html>
