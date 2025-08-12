<?php
session_start();
include 'config.php';

$message = "";
$message_type = "";

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    
    // Validasi role
    if (!in_array($role, ['user', 'admin'])) {
        $message = "Error: Role tidak valid!";
        $message_type = "error";
    } else {
        // Cek apakah username sudah ada
        $check_sql = "SELECT id FROM users WHERE username = '$username'";
        $check_result = $conn->query($check_sql);
        
        if ($check_result->num_rows > 0) {
            $message = "Error: Username sudah digunakan!";
            $message_type = "error";
        } else {
            $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
            
            if ($conn->query($sql) === TRUE) {
                $message = "Registrasi berhasil! Role: " . ucfirst($role);
                $message_type = "success";
            } else {
                $message = "Error: " . $conn->error;
                $message_type = "error";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registrasi</title>
    <link rel="stylesheet" type="text/css" href="assets/main.css">
</head>
<body class="register-body">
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
    <div class="register-box">
        <h2>Registrasi Akun</h2>
        <?php if ($message): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        <form method="post" action="">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            
            <div class="role-selection">
                <label for="role" style="display: block; margin: 10px 0 5px 0; color: #333; font-weight: 500;">Pilih Role:</label>
                <select name="role" id="role" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 16px; background: #fff;">
                    <option value="">-- Pilih Role --</option>
                    <option value="user">👤 User (Pembeli)</option>
                    <option value="admin">👨‍💼 Admin (Pengelola)</option>
                </select>
            </div>
            
            <button type="submit" name="register">Daftar</button>
        </form>
        <a href="login.php">Sudah punya akun? Login</a>
        <a href="index.php">Kembali ke Toko</a>
    </div>
</body>
</html>