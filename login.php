<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $ambil = $conn->query("SELECT * FROM admin WHERE username='$user' AND password='$pass'");
    $cocok = $ambil->num_rows;

    if ($cocok == 1) {
        $_SESSION['admin'] = $ambil->fetch_assoc();
        echo "<script>alert('Login Berhasil!'); location='admin.php';</script>";
    } else {
        echo "<script>alert('Username atau Password Salah!'); location='login.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Admin - Sahrul Books</title>
    <style>
        /* Pakai CSS biru estetik kamu tadi */
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #eef2f7; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 350px; text-align: center; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 10px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #3b82f6; color: white; border: none; border-radius: 10px; cursor: pointer; font-weight: bold; }
        button:hover { background: #0f172a; }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>Admin Login</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Masuk</button>
        </form>
    </div>
</body>
</html>