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
$items_sql = "SELECT ti.*, p.name as product_name 
              FROM transaction_items ti 
              JOIN products p ON ti.product_id = p.id 
              WHERE ti.transaction_id = '$transaction_id'";
$items_result = $conn->query($items_sql);

$payment_methods = [
    'credit_card' => 'Kartu Kredit',
    'bank_transfer' => 'Transfer Bank', 
    'e_wallet' => 'E-Wallet',
    'cod' => 'Bayar di Tempat'
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Print Receipt - KreasiKita</title>
    <meta charset="UTF-8">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            line-height: 1.4;
            max-width: 300px;
            margin: 20px auto;
            padding: 20px;
            background: white;
        }
        
        .receipt-container {
            border: 1px solid #000;
            padding: 15px;
        }
        
        .header {
            text-align: center;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        
        .company-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .company-info {
            font-size: 10px;
            margin-bottom: 5px;
        }
        
        .section {
            margin: 15px 0;
        }
        
        .section-title {
            font-weight: bold;
            border-bottom: 1px solid #000;
            margin-bottom: 8px;
            padding-bottom: 2px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin: 3px 0;
        }
        
        .item-row {
            margin: 8px 0;
            border-bottom: 1px dotted #ccc;
            padding-bottom: 5px;
        }
        
        .item-name {
            font-weight: bold;
            margin-bottom: 2px;
        }
        
        .item-details {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
        }
        
        .total-section {
            border-top: 1px solid #000;
            margin-top: 15px;
            padding-top: 10px;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            margin: 3px 0;
        }
        
        .final-total {
            font-weight: bold;
            font-size: 14px;
            border-top: 1px dashed #000;
            padding-top: 5px;
            margin-top: 8px;
        }
        
        .footer {
            text-align: center;
            margin-top: 20px;
            border-top: 1px dashed #000;
            padding-top: 10px;
            font-size: 10px;
        }
        
        .print-btn {
            text-align: center;
            margin: 20px 0;
        }
        
        .btn {
            background: #2980f2;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            margin: 0 5px;
            font-size: 14px;
        }
        
        .btn:hover {
            background: #1e6bb8;
        }
        
        @media print {
            .print-btn {
                display: none;
            }
            body {
                margin: 0;
                padding: 0;
            }
            .receipt-container {
                border: none;
                max-width: 100%;
                width: 100%;
            }
        }
    </style>
    <script>
        function printReceipt() {
            window.print();
        }
        
        function goBack() {
            window.history.back();
        }
    </script>
</head>
<body>
    <div class="print-btn">
        <button onclick="printReceipt()" class="btn">🖨️ Print Receipt</button>
        <button onclick="goBack()" class="btn" style="background: #666;">← Kembali</button>
    </div>

    <div class="receipt-container">
        <div class="header">
            <div class="company-name">KREASIKITA</div>
            <div class="company-info">Toko Online Terpercaya</div>
            <div class="company-info">localhost/KreasiKita</div>
            <div class="company-info">Tel: 0800-1234-5678</div>
        </div>

        <div class="section">
            <div class="section-title">RECEIPT / STRUK</div>
            <div class="info-row">
                <span>No. Transaksi:</span>
                <span>#<?php echo str_pad($transaction['id'], 6, '0', STR_PAD_LEFT); ?></span>
            </div>
            <div class="info-row">
                <span>Tanggal:</span>
                <span><?php echo date('d/m/y H:i', strtotime($transaction['created_at'] ?? 'now')); ?></span>
            </div>
            <div class="info-row">
                <span>Customer:</span>
                <span><?php echo substr($transaction['username'], 0, 15); ?></span>
            </div>
            <div class="info-row">
                <span>Pembayaran:</span>
                <span><?php echo $payment_methods[$transaction['payment_method']] ?? 'Unknown'; ?></span>
            </div>
        </div>

        <div class="section">
            <div class="section-title">ITEMS DIBELI</div>
            <?php 
            $grand_total = 0;
            while ($item = $items_result->fetch_assoc()): 
                $subtotal = $item['price'] * $item['quantity'];
                $grand_total += $subtotal;
            ?>
            <div class="item-row">
                <div class="item-name"><?php echo substr($item['product_name'], 0, 25); ?></div>
                <div class="item-details">
                    <span><?php echo $item['quantity']; ?> x Rp<?php echo number_format($item['price'], 0, ',', '.'); ?></span>
                    <span>Rp<?php echo number_format($subtotal, 0, ',', '.'); ?></span>
                </div>
            </div>
            <?php endwhile; ?>
        </div>

        <div class="total-section">
            <div class="total-row">
                <span>Subtotal:</span>
                <span>Rp<?php echo number_format($grand_total, 0, ',', '.'); ?></span>
            </div>
            <div class="total-row">
                <span>Pajak:</span>
                <span>Rp0</span>
            </div>
            <div class="total-row">
                <span>Ongkir:</span>
                <span>Gratis</span>
            </div>
            <div class="total-row final-total">
                <span>TOTAL:</span>
                <span>Rp<?php echo number_format($transaction['total_amount'], 0, ',', '.'); ?></span>
            </div>
        </div>

        <div class="footer">
            <div style="margin-bottom: 10px;">
                <strong>TERIMA KASIH!</strong>
            </div>
            <div>Barang yang sudah dibeli tidak dapat dikembalikan</div>
            <div style="margin-top: 8px;">
                Printed: <?php echo date('d/m/Y H:i:s'); ?>
            </div>
            <div style="margin-top: 10px; border-top: 1px dotted #000; padding-top: 5px;">
                --- KREASIKITA RECEIPT ---
            </div>
        </div>
    </div>
</body>
</html>
