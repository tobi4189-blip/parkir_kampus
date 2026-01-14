<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Ambil user berdasarkan username
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // --- Cek password dengan hash baru ---
        if (password_verify($password, $row['password'])) {
            $valid = true;
        }
        // --- Cek password lama (MD5) ---
        elseif ($row['password'] === md5($password)) {
            $valid = true;

            // Upgrade ke password_hash agar aman
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $update = $conn->prepare("UPDATE users SET password=? WHERE user_id=?");
            $update->bind_param("si", $newHash, $row['user_id']);
            $update->execute();
        } else {
            $valid = false;
        }

        if ($valid) {
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];

            if ($row['role'] == 'admin') {
                header("Location: dashboard_admin.php");
                exit;
            } else {
                header("Location: dashboard_user.php");
                exit;
            }
        } else {
            echo "<script>alert('❌ Username atau password salah!');</script>";
        }
    } else {
        echo "<script>alert('❌ Username tidak ditemukan!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Parkir Kampus</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Kanit:wght@400;600;800&display=swap');
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Kanit', sans-serif;
}
@keyframes bgShift {
    0% { background-color: #021b29; }
    50% { background-color: #032a3b; }
    100% { background-color: #021b29; }
}
body {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
    animation: bgShift 8s ease-in-out infinite;
    background: #032a3b;
    color: #e5cda7;
}
.login-container {
    background: #043a50;
    padding: 40px 35px;
    border-radius: 16px;
    width: 380px;
    max-width: 90%;
    text-align: center;
    border: 2px solid #e5cda7;
    box-shadow: 0 0 20px rgba(229, 205, 167, 0.3);
    transition: all 0.3s ease;
}
.login-container:hover {
    box-shadow: 0 0 25px rgba(229, 205, 167, 0.5);
    transform: scale(1.02);
}
h2 {
    margin-bottom: 25px;
    color: #e5cda7;
    font-weight: 800;
    letter-spacing: 1px;
}
form {
    display: flex;
    flex-direction: column;
}
input[type="text"], input[type="password"] {
    padding: 14px;
    margin: 10px 0;
    border: 1px solid #e5cda7;
    border-radius: 10px;
    background: #032a3b;
    color: #e5cda7;
    font-size: 16px;
    transition: all 0.3s ease;
}
input::placeholder {
    color: #e5cda7;
    opacity: 0.7;
}
input:focus {
    outline: none;
    border-color: #e5cda7;
    box-shadow: 0 0 10px rgba(229, 205, 167, 0.6);
    transform: translateY(-2px);
}
button {
    background: #e5cda7;
    color: #032a3b;
    border: none;
    padding: 14px;
    border-radius: 10px;
    margin-top: 20px;
    font-weight: 700;
    letter-spacing: 1px;
    cursor: pointer;
    transition: all 0.3s ease;
}
button:hover {
    background: #f1dcc1;
    box-shadow: 0 0 20px rgba(229, 205, 167, 0.5);
    transform: translateY(-3px);
}
p {
    margin-top: 15px;
    color: #e5cda7;
    font-size: 14px;
}
a {
    color: #e5cda7;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}
a:hover {
    color: #fff;
    text-decoration: underline;
}
</style>
</head>
<body>
<div class="login-container">
    <h2>LOGIN PARKIR KAMPUS</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">MASUK</button>
    </form>
    <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
    <p><a href="lupa_password.php">Lupa Password?</a></p>
</div>
</body>
</html>
