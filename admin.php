<?php
session_start();
include 'config.php';

// Cek apakah user adalah admin
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_sql = "SELECT role FROM users WHERE id = '".$_SESSION['user_id']."'";
$user_result = $conn->query($user_sql);
$user_row = $user_result->fetch_assoc();

if ($user_row['role'] != 'admin') {
    header("Location: index.php");
    exit();
}

$message = "";

// Tambah produk
if (isset($_POST['add_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $stock = mysqli_real_escape_string($conn, $_POST['stock']);
    
    // Handle file upload
    $image_path = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $upload_dir = "assets/images/products/";
        $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (in_array($file_extension, $allowed_extensions)) {
            // Generate unique filename
            $new_filename = 'product_' . time() . '_' . uniqid() . '.' . $file_extension;
            $upload_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $image_path = $upload_path;
            } else {
                $message = "Error: Gagal upload gambar!";
            }
        } else {
            $message = "Error: Format file tidak diizinkan! Gunakan JPG, PNG, GIF, atau WebP.";
        }
    } else {
        $message = "Error: Pilih file gambar terlebih dahulu!";
    }
    
    // Insert ke database jika upload berhasil
    if ($image_path != "") {
        $sql = "INSERT INTO products (name, price, stock, image) VALUES ('$name', '$price', '$stock', '$image_path')";
        if ($conn->query($sql)) {
            $message = "Produk berhasil ditambahkan!";
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}

// Update produk
if (isset($_POST['update_product'])) {
    $id = $_POST['product_id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    
    // Handle file upload untuk update
    $image_path = $_POST['current_image']; // Gunakan gambar lama sebagai default
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $upload_dir = "assets/images/products/";
        $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (in_array($file_extension, $allowed_extensions)) {
            // Generate unique filename
            $new_filename = 'product_' . time() . '_' . uniqid() . '.' . $file_extension;
            $upload_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                // Hapus gambar lama jika ada dan bukan default
                if ($_POST['current_image'] && file_exists($_POST['current_image'])) {
                    unlink($_POST['current_image']);
                }
                $image_path = $upload_path;
            }
        }
    }
    
    $sql = "UPDATE products SET name='$name', price='$price', stock='$stock', image='$image_path' WHERE id='$id'";
    if ($conn->query($sql)) {
        $message = "Produk berhasil diupdate!";
    } else {
        $message = "Error: " . $conn->error;
    }
}

// Hapus produk
if (isset($_POST['delete_product'])) {
    $id = $_POST['product_id'];
    $sql = "DELETE FROM products WHERE id='$id'";
    if ($conn->query($sql)) {
        $message = "Produk berhasil dihapus!";
    } else {
        $message = "Error: " . $conn->error;
    }
}

// Ambil semua produk
$products_sql = "SELECT * FROM products ORDER BY id DESC";
$products_result = $conn->query($products_sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - KreasiKita</title>
    <link rel="stylesheet" type="text/css" href="assets/main.css">
</head>
<body>
    <!-- Header sama seperti halaman lain -->
    <header class="main-header">
        <div class="header-left">
            <img src="assets/images/KreasiKita.png" alt="Logo" class="logo-img">
            <span class="brand-text">KreasiKita</span>
        </div>
        <nav class="header-right">
            <a href="index.php">Halaman Utama</a>
            <a href="admin.php">Admin Panel</a>
            <a href="cart.php">Keranjang (<?php echo count($_SESSION['cart'] ?? []); ?>)</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <div class="admin-container">
        <h1 style="color: #fff; text-align: center;">Admin Panel</h1>
        
        <?php if ($message): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>

        <!-- Form Tambah Produk -->
        <div class="admin-section">
            <h2>Tambah Produk Baru</h2>
            <form method="post" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Nama Produk:</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>Harga:</label>
                    <input type="number" name="price" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>Stok:</label>
                    <input type="number" name="stock" required>
                </div>
                <div class="form-group">
                    <label>Gambar Produk:</label>
                    <input type="file" name="image" accept="image/*" required>
                    <small style="color: #666; font-size: 0.9em;">
                        <strong>Pilih file gambar dari laptop Anda</strong>
                        <br>• Format yang didukung: JPG, PNG, GIF, WebP
                        <br>• Ukuran maksimal: 5MB
                        <br>• Rekomendasi ukuran: 300x300px atau 400x400px
                    </small>
                </div>
                <button type="submit" name="add_product" class="btn">Tambah Produk</button>
            </form>
        </div>

        <!-- Daftar Produk -->
        <div class="admin-section">
            <h2>Kelola Produk</h2>
            <table class="products-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($product = $products_result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $product['id']; ?></td>
                        <td><?php echo $product['name']; ?></td>
                        <td>Rp<?php echo number_format($product['price'], 2); ?></td>
                        <td><?php echo $product['stock']; ?></td>
                        <td><img src="<?php echo $product['image']; ?>" width="50" style="border-radius: 4px;"></td>
                        <td>
                            <button onclick="editProduct(<?php echo $product['id']; ?>, '<?php echo $product['name']; ?>', <?php echo $product['price']; ?>, <?php echo $product['stock']; ?>, '<?php echo $product['image']; ?>')" class="btn">Edit</button>
                            <form method="post" style="display: inline;">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <button type="submit" name="delete_product" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Form Edit Produk (Hidden) -->
        <div id="editForm" class="admin-section" style="display: none;">
            <h2>Edit Produk</h2>
            <form method="post" action="" enctype="multipart/form-data">
                <input type="hidden" name="product_id" id="edit_id">
                <input type="hidden" name="current_image" id="edit_current_image">
                <div class="form-group">
                    <label>Nama Produk:</label>
                    <input type="text" name="name" id="edit_name" required>
                </div>
                <div class="form-group">
                    <label>Harga:</label>
                    <input type="number" name="price" id="edit_price" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>Stok:</label>
                    <input type="number" name="stock" id="edit_stock" required>
                </div>
                <div class="form-group">
                    <label>Gambar Saat Ini:</label>
                    <img id="current_image_preview" src="" alt="Gambar Produk" style="max-width: 100px; max-height: 100px; border: 1px solid #ddd; border-radius: 5px; margin-bottom: 10px;">
                    <br>
                    <label>Ganti Gambar (Opsional):</label>
                    <input type="file" name="image" accept="image/*">
                    <small style="color: #666; font-size: 0.9em;">
                        <br>• Kosongkan jika tidak ingin mengganti gambar
                        <br>• Format: JPG, PNG, GIF, WebP
                        <br>• Ukuran maksimal: 5MB
                    </small>
                </div>
                <button type="submit" name="update_product" class="btn">Update Produk</button>
                <button type="button" onclick="cancelEdit()" class="btn btn-danger">Batal</button>
            </form>
        </div>
    </div>

    <script>
        function editProduct(id, name, price, stock, image) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_price').value = price;
            document.getElementById('edit_stock').value = stock;
            document.getElementById('edit_current_image').value = image;
            document.getElementById('current_image_preview').src = image;
            document.getElementById('editForm').style.display = 'block';
            document.getElementById('editForm').scrollIntoView();
        }

        function cancelEdit() {
            document.getElementById('editForm').style.display = 'none';
        }
    </script>
</body>
</html>
