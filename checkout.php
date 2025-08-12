<?php
session_start();
include 'config.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Cek apakah keranjang tidak kosong
if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

$message = "";
$payment_methods = [
    'cash' => 'Tunai',
    'transfer' => 'Transfer Bank',
    'ewallet' => 'E-Wallet (OVO/GoPay/DANA)',
    'credit_card' => 'Kartu Kredit'
];

// Hitung total
$total_price = 0;
$cart_items = [];

foreach ($_SESSION['cart'] as $product_id => $quantity) {
    $sql = "SELECT * FROM products WHERE id = '$product_id'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $subtotal = $row['price'] * $quantity;
        $total_price += $subtotal;
        $cart_items[] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'price' => $row['price'],
            'quantity' => $quantity,
            'subtotal' => $subtotal
        ];
    }
}

// Proses pembayaran
if (isset($_POST['process_payment'])) {
    $payment_method = $_POST['payment_method'];
    $user_id = $_SESSION['user_id'];
    
    // Mulai transaksi database
    $conn->begin_transaction();
    
    try {
        // Insert ke tabel transactions
        $trans_sql = "INSERT INTO transactions (user_id, total_amount, payment_method, created_at) VALUES ('$user_id', '$total_price', '$payment_method', NOW())";
        $conn->query($trans_sql);
        $transaction_id = $conn->insert_id;
        
        // Insert detail items dan update stok
        foreach ($cart_items as $item) {
            // Insert transaction items
            $item_sql = "INSERT INTO transaction_items (transaction_id, product_id, product_name, quantity, price, subtotal) 
                        VALUES ('$transaction_id', '".$item['id']."', '".$item['name']."', '".$item['quantity']."', '".$item['price']."', '".$item['subtotal']."')";
            $conn->query($item_sql);
            
            // Update stok produk
            $update_stock_sql = "UPDATE products SET stock = stock - ".$item['quantity']." WHERE id = '".$item['id']."'";
            $conn->query($update_stock_sql);
        }
        
        // Commit transaksi
        $conn->commit();
        
        // Kosongkan keranjang
        $_SESSION['cart'] = [];
        
        // Redirect ke halaman struk
        header("Location: receipt.php?transaction_id=$transaction_id");
        exit();
        
    } catch (Exception $e) {
        // Rollback jika ada error
        $conn->rollback();
        $message = "Terjadi kesalahan dalam proses pembayaran: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout - KreasiKita</title>
    <link rel="stylesheet" type="text/css" href="assets/main.css">
</head>
<body>
    <!-- Header -->
    <header class="main-header">
        <div class="header-left">
            <img src="assets/images/KreasiKita.png" alt="Logo" class="logo-img">
            <span class="brand-text">KreasiKita</span>
        </div>
        <nav class="header-right">
            <a href="index.php">Halaman Utama</a>
            <a href="cart.php">Keranjang (<?php echo count($_SESSION['cart'] ?? []); ?>)</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <div class="checkout-container">
        <h1 style="color: #fff; text-align: center;">Checkout</h1>
        
        <?php if ($message): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 12px; border-radius: 6px; margin-bottom: 16px;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <!-- Ringkasan Pesanan -->
        <div class="checkout-section">
            <h2>Ringkasan Pesanan</h2>
            <?php foreach ($cart_items as $item): ?>
                <div class="item-row">
                    <span><?php echo $item['name']; ?> (x<?php echo $item['quantity']; ?>)</span>
                    <span>Rp<?php echo number_format($item['subtotal'], 2); ?></span>
                </div>
            <?php endforeach; ?>
            <div class="order-summary">
                <div class="total-row">
                    <span>Total Pembayaran:</span>
                    <span>Rp<?php echo number_format($total_price, 2); ?></span>
                </div>
            </div>
        </div>

        <!-- Pilihan Pembayaran -->
        <div class="checkout-section">
            <h2>Metode Pembayaran</h2>
            <form method="post" action="">
                <?php foreach ($payment_methods as $key => $label): ?>
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="<?php echo $key; ?>" required>
                        <?php echo $label; ?>
                    </label>
                <?php endforeach; ?>
                
                <div style="margin-top: 24px;">
                    <a href="cart.php" class="btn btn-secondary">Kembali ke Keranjang</a>
                    <button type="submit" name="process_payment" class="btn">Bayar Sekarang</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Highlight selected payment method
        document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
            radio.addEventListener('change', function() {
                document.querySelectorAll('.payment-option').forEach(option => {
                    option.classList.remove('selected');
                });
                this.closest('.payment-option').classList.add('selected');
            });
        });
    </script>
</body>
</html>
