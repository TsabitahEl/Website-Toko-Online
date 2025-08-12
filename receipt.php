<?php
session_start();
include 'config.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$transaction_id = $_GET['transaction_id'] ?? 0;

// Ambil data transaksi
$trans_sql = "SELECT t.*, u.username FROM transactions t 
              JOIN users u ON t.user_id = u.id 
              WHERE t.id = '$transaction_id' AND t.user_id = '".$_SESSION['user_id']."'";
$trans_result = $conn->query($trans_sql);

if ($trans_result->num_rows == 0) {
    header("Location: index.php");
    exit();
}

$transaction = $trans_result->fetch_assoc();

// Ambil detail items
$items_sql = "SELECT * FROM transaction_items WHERE transaction_id = '$transaction_id'";
$items_result = $conn->query($items_sql);

$payment_methods = [
    'cash' => 'Tunai',
    'transfer' => 'Transfer Bank',
    'ewallet' => 'E-Wallet (OVO/GoPay/DANA)',
    'credit_card' => 'Kartu Kredit'
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Struk Pembayaran - KreasiKita</title>
    <link rel="stylesheet" type="text/css" href="assets/main.css">
</head>
    </style>
</head>
<body>
    <!-- Header -->
    <header class="main-header no-print">
        <div class="header-left">
            <img src="assets/images/KreasiKita.png" alt="Logo" class="logo-img">
            <span class="brand-text">KreasiKita</span>
        </div>
        <nav class="header-right">
            <a href="index.php">Halaman Utama</a>
            <a href="cart.php">Keranjang</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <div class="receipt-container">
        <div class="receipt-box">
            <!-- Header Struk -->
            <div class="receipt-header">
                <h1>KreasiKita</h1>
                <p>Toko Online Terpercaya</p>
                <p>Jl. Contoh No. 123, Kota Contoh</p>
                <p>Telp: (021) 1234-5678</p>
            </div>

            <!-- Info Transaksi -->
            <div class="receipt-info">
                <div class="info-item">
                    <span class="info-label">No. Transaksi:</span>
                    <span class="info-value">#TRX<?php echo str_pad($transaction['id'], 6, '0', STR_PAD_LEFT); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Tanggal:</span>
                    <span class="info-value"><?php echo date('d/m/Y H:i:s', strtotime($transaction['created_at'] ?? 'now')); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Customer:</span>
                    <span class="info-value"><?php echo $transaction['username']; ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Metode Pembayaran:</span>
                    <span class="info-value"><?php echo $payment_methods[$transaction['payment_method']]; ?></span>
                </div>
            </div>

            <!-- Daftar Items -->
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Qty</th>
                        <th>Harga</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($item = $items_result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $item['product_name']; ?></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td>Rp<?php echo number_format($item['price'], 2); ?></td>
                        <td>Rp<?php echo number_format($item['subtotal'], 2); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

            <!-- Total -->
            <div class="total-section">
                <div class="total-row total-final">
                    <span>Total Pembayaran:</span>
                    <span>Rp<?php echo number_format($transaction['total_amount'], 2); ?></span>
                </div>
            </div>

            <!-- Footer -->
            <div class="receipt-footer">
                <p><strong>Terima kasih telah berbelanja di KreasiKita!</strong></p>
                <p>Barang yang sudah dibeli tidak dapat dikembalikan</p>
                <p>Simpan struk ini sebagai bukti pembelian yang sah</p>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="no-print" style="text-align: center;">
            <a href="print_receipt.php?transaction_id=<?php echo $transaction_id; ?>" class="btn" style="background: #e74c3c;">🧾 Print Receipt</a>
            <a href="index.php" class="btn">🏠 Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>
