<?php
session_start();
include 'config.php';

// Menambahkan produk ke keranjang
if (isset($_POST['add_to_cart']) && isset($_SESSION['user_id'])) {
    $product_id = $_POST['product_id'];
    
    // Cek stok produk
    $stock_sql = "SELECT stock FROM products WHERE id = '$product_id'";
    $stock_result = $conn->query($stock_sql);
    $stock_row = $stock_result->fetch_assoc();
    
    $current_cart_qty = isset($_SESSION['cart'][$product_id]) ? $_SESSION['cart'][$product_id] : 0;
    
    if ($stock_row['stock'] > $current_cart_qty) {
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]++;
        } else {
            $_SESSION['cart'][$product_id] = 1;
        }
        $success_message = "Produk berhasil ditambahkan ke keranjang!";
    } else {
        $error_message = "Stok tidak mencukupi!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kreasi Kita</title>
    <link rel="stylesheet" type="text/css" href="assets/main.css">
</head>
<body>
    <!-- Custom Header Start -->
     <header class="main-header">
        <div class="header-left">
            <img src="assets/images/KreasiKita.png" alt="Logo" class="logo-img">
            <span class="brand-text">KreasiKita</span>
        </div>
        <nav class="header-right">
            <a href="index.php">Halaman Utama</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php
                // Gunakan role dari session jika ada, atau query database
                $user_role = $_SESSION['user_role'] ?? null;
                if (!$user_role) {
                    $user_sql = "SELECT role FROM users WHERE id = '".$_SESSION['user_id']."'";
                    $user_result = $conn->query($user_sql);
                    $user_row = $user_result->fetch_assoc();
                    $user_role = $user_row['role'];
                    $_SESSION['user_role'] = $user_role; // Simpan di session
                }
                ?>
                <?php if ($user_role == 'admin'): ?>
                    <a href="admin.php">👨‍💼 Admin Panel</a>
                <?php endif; ?>
                <a href="cart.php">🛒 Keranjang (<?php echo count($_SESSION['cart'] ?? []); ?>)</a>
                <span style="color: #666; margin: 0 8px;">|</span>
                <span style="color: #2980f2; font-weight: 500;">
                    <?php echo $_SESSION['username']; ?> 
                    <small style="color: #666;">(<?php echo ucfirst($user_role); ?>)</small>
                </span>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </nav>
    </header>
    <!-- Custom Header End -->

    <div class="produk-container">
        <h1 class="produk-title">Daftar Produk</h1>
        <?php
        $sql = "SELECT * FROM products";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<div class='produk-box'>";
                echo "<img src='" . $row['image'] . "' width='150'>";
                echo "<h3>" . $row['name'] . "</h3>";
                echo "<p>Harga: Rp" . number_format($row['price'], 2) . "</p>";
                echo "<p>Stok: " . $row['stock'] . "</p>";
                
                if (isset($_SESSION['user_id'])) {
                    // User sudah login, tampilkan tombol tambah ke keranjang
                    if ($row['stock'] > 0) {
                        echo "<form method='post' action=''>";
                        echo "<input type='hidden' name='product_id' value='" . $row['id'] . "'>";
                        echo "<button type='submit' name='add_to_cart'>Tambah ke Keranjang</button>";
                        echo "</form>";
                    } else {
                        echo "<button disabled>Stok Habis</button>";
                    }
                } else {
                    // User belum login, tampilkan pesan harus login
                    echo "<p style='color:#999; font-size:0.9em;'>Login untuk menambah ke keranjang</p>";
                }
                echo "</div>";
            }
        } else {
            echo "<div style='color:#fff;'>0 produk ditemukan.</div>";
        }
        ?>
    </div>
    <!--
    <div style="display:grid; justify-items:  end;">
        <a class="top-link" href="cart.php">Lihat Keranjang (<?php echo count($_SESSION['cart'] ?? []); ?>)</a>
        <a class="top-link" href="login.php">Login</a>
    </div>
    -->
</body>
</html>