<?php
session_start();
include 'config.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['user_role'] = $row['role']; // Simpan role di session
            echo "Login berhasil!";
            header("Location: index.php"); // Redirect ke halaman utama
            exit();
        } else {
            echo "Password salah.";
        }
    } else {
        echo "Username tidak ditemukan.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" type="text/css" href="assets/main.css">
</head>
<body class="login-body">
    <!-- Custom Header Start -->
     <header class="main-header">
        <div class="header-left">
            <img src="assets/images/KreasiKita.png" alt="Logo" class="logo-img">
            <span class="brand-text">KreasiKita</span>
        </div>
        <nav class="header-right">
            <a href="index.php">Halaman Utama</a>
            <a href="login.php">Login</a>
            <a href="cart.php">Keranjang</a>
            <?php echo count($_SESSION['cart'] ?? []); ?>
        </nav>
    </header>
    <!-- Custom Header End -->

    <div class="login-box">
        <h2>Login Pengguna</h2>
        <form method="post" action="">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>
        <a href="register.php" style="margin-top:12px; color:#2980f2; text-decoration:none;">Daftar Akun Baru</a>
        <a href="index.php" style="margin-top:6px; color:#2980f2; text-decoration:none; display:block;">Kembali ke Toko</a>
    </div>
</body>
</html>