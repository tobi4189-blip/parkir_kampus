<?php
session_start();
include 'db.php';

// Pastikan user login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $old_pass = $_POST['old_password'];
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    // Ambil password lama dari database
    $stmt = $conn->prepare("SELECT password FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if (!$user) {
        $message = "<p class='msg error'>❌ User tidak ditemukan!</p>";
    } elseif (!password_verify($old_pass, $user['password'])) {
        $message = "<p class='msg error'>❌ Password lama tidak sesuai!</p>";
    } elseif ($new_pass !== $confirm_pass) {
        $message = "<p class='msg error'>⚠️ Konfirmasi password baru tidak cocok!</p>";
    } else {
        // Hash password baru sebelum disimpan
        $new_hashed = password_hash($new_pass, PASSWORD_DEFAULT);

        // Update password
        $update = $conn->prepare("UPDATE users SET password = ? WHERE user_id = ?");
        $update->bind_param("si", $new_hashed, $user_id);
        $update->execute();

        if ($update->affected_rows > 0) {
            $message = "<p class='msg success'>✅ Password berhasil diubah!</p>";
        } else {
            $message = "<p class='msg error'>⚠️ Tidak ada perubahan yang disimpan.</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ubah Password</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Pacifico&display=swap" rel="stylesheet">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }

    body {
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background: linear-gradient(135deg, #032a3b, #011820);
        color: #f7f7f7;
        overflow: hidden;
    }

    .container {
        background: rgba(3, 42, 59, 0.92);
        padding: 45px 55px;
        border-radius: 25px;
        text-align: center;
        box-shadow: 0 0 35px rgba(236, 205, 167, 0.25);
        border: 2px solid #ecda7;
        width: 380px;
        animation: fadeIn 1.2s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    h2 {
        font-family: 'Pacifico', cursive;
        font-size: 30px;
        margin-bottom: 25px;
        color: #ecda7;
        letter-spacing: 1px;
        text-shadow: 0 0 12px rgba(236, 205, 167, 0.6);
    }

    form { display: flex; flex-direction: column; gap: 12px; }

    label { text-align: left; font-weight: 600; color: #f7f7f7; margin-top: 10px; }

    input[type="password"] {
        padding: 12px;
        border: none;
        border-radius: 10px;
        background: #093b52;
        color: #ecda7;
        font-size: 15px;
        transition: 0.3s ease;
    }

    input[type="password"]:focus {
        outline: none;
        background: #0c4b64;
        box-shadow: 0 0 12px rgba(236, 205, 167, 0.6);
    }

    button {
        background: linear-gradient(90deg, #ecda7, #f1d78e);
        border: none;
        color: #032a3b;
        padding: 12px;
        border-radius: 10px;
        margin-top: 18px;
        font-weight: 700;
        font-size: 16px;
        letter-spacing: 1px;
        cursor: pointer;
        transition: 0.3s ease;
        box-shadow: 0 0 14px rgba(236, 205, 167, 0.4);
    }

    button:hover {
        transform: translateY(-3px);
        box-shadow: 0 0 22px rgba(236, 205, 167, 0.7);
    }

    .msg { font-size: 14px; margin-bottom: 12px; padding: 10px; border-radius: 10px; }

    .msg.success { color: #00ff88; background: rgba(0, 255, 136, 0.08); }

    .msg.error { color: #ff5555; background: rgba(255, 85, 85, 0.08); }

    a {
        display: inline-block;
        margin-top: 22px;
        color: #ecda7;
        text-decoration: none;
        font-weight: 600;
        font-size: 15px;
        transition: 0.3s ease;
    }

    a:hover { color: #ffffff; text-shadow: 0 0 10px rgba(236, 205, 167, 0.6); }
</style>
</head>
<body>

<div class="container">
    <h2>🔒 Ubah Password</h2>
    <?= $message ?>

    <form method="POST">
        <label>Password Lama:</label>
        <input type="password" name="old_password" required>

        <label>Password Baru:</label>
        <input type="password" name="new_password" required>

        <label>Konfirmasi Password Baru:</label>
        <input type="password" name="confirm_password" required>

        <button type="submit">💾 Simpan Perubahan</button>
    </form>

    <a href="dashboard_user.php">⬅ Kembali ke Dashboard</a>
</div>

</body>
</html>
