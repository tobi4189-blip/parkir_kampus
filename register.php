<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = md5($_POST['password']); // MD5 agar cocok dengan sistem login lama
    $jenis_pengguna = $_POST['jenis_pengguna'];
    $jurusan = $_POST['jurusan'];
    $prodi = $_POST['prodi'] ?? null;
    $nim = $_POST['nim'] ?? null;
    $nip = $_POST['nip'] ?? null;

    $check = $conn->query("SELECT * FROM users WHERE username='$username'");
    if ($check->num_rows > 0) {
        echo "<script>alert('Username sudah digunakan!');</script>";
    } else {
        $sql = "INSERT INTO users (username, password, role, jenis_pengguna, jurusan, prodi, nim, nip)
                VALUES ('$username', '$password', 'user', '$jenis_pengguna', '$jurusan', '$prodi', '$nim', '$nip')";
        if ($conn->query($sql)) {
            echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='login.php';</script>";
        } else {
            echo "<script>alert('Terjadi kesalahan saat menyimpan data!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Registrasi Pengguna - Parkir Kampus</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(270deg, #032a3b, #0a3f5c, #05202d);
            background-size: 400% 400%;
            animation: bgShift 18s ease infinite;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: #EFCDA7;
        }

        @keyframes bgShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .form-container {
            background-color: rgba(3, 42, 59, 0.92);
            border: 2px solid #EFCDA7;
            border-radius: 14px;
            padding: 30px 35px;
            width: 360px;
            box-shadow: 0 0 25px rgba(239, 205, 167, 0.3);
            text-align: center;
        }

        h2 {
            color: #EFCDA7;
            font-weight: 700;
            margin-bottom: 25px;
            letter-spacing: 1px;
        }

        label {
            display: block;
            text-align: left;
            margin-top: 10px;
            font-weight: 500;
            color: #EFCDA7;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            background-color: #032a3b;
            color: #EFCDA7;
            border: 1px solid #EFCDA7;
            border-radius: 6px;
            font-size: 0.95rem;
            transition: all 0.2s;
        }

        input:focus, select:focus {
            box-shadow: 0 0 8px rgba(239, 205, 167, 0.5);
            outline: none;
        }

        button {
            background-color: #EFCDA7;
            color: #032a3b;
            border: none;
            padding: 10px 14px;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 20px;
            font-weight: 700;
            width: 100%;
            transition: all 0.3s ease;
        }

        button:hover {
            background-color: #fff;
            transform: scale(1.03);
        }

        a {
            color: #EFCDA7;
            text-decoration: underline;
            font-weight: 600;
        }

        a:hover {
            color: #fff;
        }

        p {
            margin-top: 15px;
        }

        /* Sembunyikan field dinamis */
        #nim_field, #nip_field, #prodi_field {
            display: none;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>🅿️ Registrasi Pengguna</h2>

    <form method="POST">
        <label>Username:</label>
        <input type="text" name="username" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <label>Jenis Pengguna:</label>
        <select name="jenis_pengguna" id="jenis_pengguna" required>
            <option value="">-- Pilih Jenis Pengguna --</option>
            <option value="mahasiswa">Mahasiswa</option>
            <option value="dosen">Dosen</option>
            <option value="tendik">Tendik</option>
        </select>

        <div id="nim_field">
            <label>NIM:</label>
            <input type="text" name="nim">
        </div>

        <div id="nip_field">
            <label>NIP:</label>
            <input type="text" name="nip">
        </div>

        <label>Jurusan:</label>
        <input type="text" name="jurusan" required>

        <div id="prodi_field">
            <label>Program Studi:</label>
            <input type="text" name="prodi">
        </div>

        <button type="submit">Daftar</button>
    </form>

    <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
</div>

<script>
const jenis = document.getElementById("jenis_pengguna");
const nimField = document.getElementById("nim_field");
const nipField = document.getElementById("nip_field");
const prodiField = document.getElementById("prodi_field");

jenis.addEventListener("change", function() {
    if (this.value === "mahasiswa") {
        nimField.style.display = "block";
        prodiField.style.display = "block";
        nipField.style.display = "none";
    } else if (this.value === "dosen" || this.value === "tendik") {
        nipField.style.display = "block";
        nimField.style.display = "none";
        prodiField.style.display = "none";
    } else {
        nimField.style.display = "none";
        nipField.style.display = "none";
        prodiField.style.display = "none";
    }
});
</script>

</body>
</html>
