<?php
include 'db.php';
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $jenis = $_POST['jenis']; // nim atau nip
    $id = trim($_POST['id']);
    $newpass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    // Cek apakah username dan NIM/NIP cocok
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? AND $jenis=?");
    $stmt->bind_param("ss", $username, $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Update password ke hash baru
        $update = $conn->prepare("UPDATE users SET password=? WHERE username=?");
        $update->bind_param("ss", $newpass, $username);
        $update->execute();

        $message = "<p class='msg success'>✅ Password berhasil direset! Silakan login kembali.</p>";
    } else {
        $message = "<p class='msg error'>❌ Username dan $jenis tidak cocok!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Lupa Password - Parkir Kampus</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Kanit:wght@400;600;800&display=swap');

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Kanit', sans-serif;
}

/* ===== LATAR BIRU TUA DENGAN ANIMASI ===== */
@keyframes bgWave {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}
body {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
    background: linear-gradient(135deg, #021f2f, #032a3b, #043a50);
    background-size: 300% 300%;
    animation: bgWave 12s ease-in-out infinite;
    color: #e5cda7;
}

/* ===== KOTAK FORM ===== */
form {
    background: rgba(3, 42, 59, 0.9);
    padding: 30px 25px;
    border-radius: 14px;
    width: 340px;
    max-width: 90%;
    box-shadow: 0 0 20px rgba(229, 205, 167, 0.25);
    border: 1.5px solid #e5cda7;
    backdrop-filter: blur(4px);
    transition: all 0.3s ease;
}
form:hover {
    transform: scale(1.02);
    box-shadow: 0 0 25px rgba(229, 205, 167, 0.4);
}

h2 {
    color: #e5cda7;
    text-align: center;
    margin-bottom: 18px;
    font-weight: 800;
    letter-spacing: 1px;
}

/* ===== INPUT DAN SELECT ===== */
input, select {
    width: 100%;
    padding: 10px;
    margin: 8px 0 12px 0;
    border: 1px solid #e5cda7;
    border-radius: 8px;
    background: #032a3b;
    color: #e5cda7;
    font-size: 15px;
    transition: all 0.3s ease;
}
input::placeholder {
    color: #e5cda7;
    opacity: 0.7;
}
input:focus, select:focus {
    outline: none;
    border-color: #e5cda7;
    box-shadow: 0 0 10px rgba(229, 205, 167, 0.6);
    transform: translateY(-2px);
}

/* ===== TOMBOL ===== */
button {
    background: #e5cda7;
    color: #032a3b;
    border: none;
    padding: 12px;
    border-radius: 8px;
    width: 100%;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s ease;
}
button:hover {
    background: #f1dcc1;
    box-shadow: 0 0 20px rgba(229, 205, 167, 0.4);
    transform: translateY(-3px);
}

/* ===== PESAN HASIL ===== */
.msg {
    text-align: center;
    margin-bottom: 15px;
    font-weight: 600;
}
.success {
    color: #9be39b;
}
.error {
    color: #ff7b7b;
}

/* ===== LINK ===== */
p {
    text-align: center;
    margin-top: 15px;
}
a {
    color: #e5cda7;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
}
a:hover {
    color: #fff;
    text-decoration: underline;
}
</style>
</head>
<body>

<h2>🔐 Lupa Password</h2>
<?= $message ?>

<form method="POST">
    <label>Username:</label>
    <input type="text" name="username" placeholder="Masukkan username Anda" required>

    <label>Pilih Jenis ID:</label>
    <select name="jenis" required>
        <option value="nim">NIM (Mahasiswa)</option>
        <option value="nip">NIP (Dosen / Tendik)</option>
    </select>

    <label>Masukkan NIM / NIP:</label>
    <input type="text" name="id" placeholder="Masukkan NIM atau NIP" required>

    <label>Password Baru:</label>
    <input type="password" name="new_password" placeholder="Masukkan password baru" required>

    <button type="submit">Reset Password</button>
</form>

<p><a href="login.php">⬅ Kembali ke Login</a></p>

</body>
</html>
