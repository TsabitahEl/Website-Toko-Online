<?php
session_start();
include 'config.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

// Update quantity
if (isset($_POST['update_quantity'])) {
    $product_id = $_POST['product_id'];
    $new_quantity = $_POST['quantity'];
    
    if ($new_quantity > 0) {
        // Cek stok
        $stock_sql = "SELECT stock FROM products WHERE id = '$product_id'";
        $stock_result = $conn->query($stock_sql);
        $stock_row = $stock_result->fetch_assoc();
        
        if ($new_quantity <= $stock_row['stock']) {
            $_SESSION['cart'][$product_id] = $new_quantity;
            $message = "Jumlah berhasil diupdate!";
        } else {
            $message = "Jumlah melebihi stok yang tersedia!";
        }
    }
}

// Remove item
if (isset($_POST['remove_item'])) {
    $product_id = $_POST['product_id'];
    unset($_SESSION['cart'][$product_id]);
    $message = "Item berhasil dihapus dari keranjang!";
}

// Clear cart
if (isset($_POST['clear_cart'])) {
    $_SESSION['cart'] = [];
    $message = "Keranjang berhasil dikosongkan!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Keranjang Belanja</title>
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
                // Cek role user
                $user_sql = "SELECT role FROM users WHERE id = '".$_SESSION['user_id']."'";
                $user_result = $conn->query($user_sql);
                $user_row = $user_result->fetch_assoc();
                ?>
                <?php if ($user_row['role'] == 'admin'): ?>
                    <a href="admin.php">Admin Panel</a>
                <?php endif; ?>
                <a href="cart.php">Keranjang (<?php echo count($_SESSION['cart'] ?? []); ?>)</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </nav>
    </header>
    <!-- Custom Header End -->
    
    <div class="cart-container">
        <h1 class="cart-title">Keranjang Belanja</h1>
        
        <?php if ($message): ?>
            <div style="background: #d4edda; color: #155724; padding: 12px; border-radius: 6px; margin-bottom: 16px; max-width: 600px; width: 100%;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <?php
        if (!empty($_SESSION['cart'])) {
            $total_price = 0;
            echo "<form method='post' style='width: 100%; max-width: 600px;'>";
            echo "<button type='submit' name='clear_cart' class='btn btn-danger' style='margin-bottom: 16px;' onclick=\"return confirm('Yakin ingin mengosongkan keranjang?')\">Kosongkan Keranjang</button>";
            echo "</form>";
            
            foreach ($_SESSION['cart'] as $product_id => $quantity) {
                $sql = "SELECT * FROM products WHERE id = '$product_id'";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    $subtotal = $row['price'] * $quantity;
                    $total_price += $subtotal;

                    echo "<div class='cart-item'>";
                    echo "<h3>" . $row['name'] . "</h3>";
                    echo "<p>Harga per item: Rp" . number_format($row['price'], 2) . "</p>";
                    echo "<p>Stok tersedia: " . $row['stock'] . "</p>";
                    
                    echo "<form method='post' style='display: inline-block; margin-right: 10px;'>";
                    echo "<input type='hidden' name='product_id' value='" . $product_id . "'>";
                    echo "<label>Jumlah: </label>";
                    echo "<input type='number' name='quantity' value='" . $quantity . "' min='1' max='" . $row['stock'] . "' style='width: 60px; margin: 0 8px;'>";
                    echo "<button type='submit' name='update_quantity' class='btn' style='padding: 4px 8px; font-size: 14px;'>Update</button>";
                    echo "</form>";
                    
                    echo "<form method='post' style='display: inline-block;'>";
                    echo "<input type='hidden' name='product_id' value='" . $product_id . "'>";
                    echo "<button type='submit' name='remove_item' class='btn btn-danger' style='padding: 4px 8px; font-size: 14px;' onclick=\"return confirm('Yakin ingin menghapus item ini?')\">Hapus</button>";
                    echo "</form>";
                    
                    echo "<p><strong>Subtotal: Rp" . number_format($subtotal, 2) . "</strong></p>";
                    echo "</div>";
                }
            }
            echo "<div class='cart-total'>";
            echo "<h2>Total Harga: Rp" . number_format($total_price, 2) . "</h2>";
            echo "<a href='checkout.php' class='btn' style='display: inline-block; text-decoration: none; padding: 12px 24px; margin-top: 16px;'>Lanjut ke Pembayaran</a>";
            echo "</div>";
        } else {
            echo "<div class='cart-empty'>";
            echo "<p>Keranjang kosong.</p>";
            echo "</div>";
        }
        ?>
        <a href="index.php" class="back-link">Kembali ke Toko</a>
    </div>
</body>
</html>