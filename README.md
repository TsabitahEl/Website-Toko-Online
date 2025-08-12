# 🛒 KreasiKita - E-Commerce Website

Sistem e-commerce modern dengan PHP & MySQL yang dilengkapi dengan fitur admin panel, sistem pembayaran, dan role management.

## ✨ **Fitur Utama**

### 🔐 **Authentication System**
- **Login/Register** dengan role selection (User/Admin)
- **Session management** yang aman
- **Role-based access control**

### 🛍️ **Shopping System**
- **Product catalog** dengan gambar
- **Shopping cart** dengan stock validation
- **Multiple payment methods** (Credit Card, Bank Transfer, E-Wallet, COD)
- **Digital receipt** dengan print option

### 👨‍💼 **Admin Panel**
- **CRUD operations** untuk produk
- **File upload** gambar produk dari laptop
- **Stock management**
- **User management**

### 📱 **UI/UX**
- **Responsive design** untuk semua device
- **Modern blue gradient** theme
- **Professional admin interface**
- **User-friendly navigation**

## 🚀 **Technology Stack**

- **Backend**: PHP 8.x
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript
- **Development**: XAMPP Local Server

## 📋 **Requirements**

- PHP 8.0 atau lebih baru
- MySQL 5.7 atau lebih baru
- Web server (Apache/Nginx)
- Browser modern

## ⚙️ **Installation**

### 1. **Clone Repository**
```bash
git clone https://github.com/TsabitahEl/Website-Toko-Online.git
cd Website-Toko-Online
```

### 2. **Database Setup**
1. Buat database `db_toko` di phpMyAdmin
2. Import file `db_toko.sql`
3. Update konfigurasi di `config.php`:
```php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "db_toko";
```

### 3. **File Permissions**
Pastikan folder `assets/images/products/` memiliki permission write:
```bash
chmod 755 assets/images/products/
```

### 4. **Access Website**
- Buka browser: `http://localhost/Website-Toko-Online/`
- Register sebagai Admin atau User
- Mulai gunakan sistem

## 👥 **User Roles**

### **👤 User (Pembeli)**
- ✅ Browse produk
- ✅ Add to cart
- ✅ Checkout & payment
- ✅ View digital receipt

### **👨‍💼 Admin (Pengelola)**
- ✅ Semua fitur User +
- ✅ Admin Panel access
- ✅ CRUD produk
- ✅ Upload gambar produk
- ✅ Stock management

## 📁 **Struktur Project**

```
KreasiKita/
├── assets/
│   ├── main.css           # Stylesheet utama
│   └── images/
│       └── products/      # Upload gambar produk
├── admin.php              # Admin panel
├── cart.php               # Shopping cart
├── checkout.php           # Payment process
├── config.php             # Database config
├── index.php              # Homepage
├── login.php              # Login page
├── register.php           # Registration
├── receipt.php            # Digital receipt
├── print_receipt.php      # Print receipt
├── logout.php             # Logout
└── db_toko.sql           # Database structure
```

## 🔒 **Security Features**

- **Password hashing** dengan PHP password_hash()
- **SQL injection protection** dengan mysqli_real_escape_string()
- **Session security** management
- **File upload validation**
- **Role-based access control**

## 🎨 **Screenshots**

### Homepage
Modern product catalog dengan blue gradient theme

### Admin Panel
Professional interface untuk manage produk dengan file upload

### Shopping Cart
Cart system dengan stock validation dan payment options

## 🔧 **Development**

### **Local Development Setup**
1. Install XAMPP
2. Clone repository ke `htdocs/`
3. Setup database
4. Start Apache & MySQL
5. Access via browser

### **Contributing**
1. Fork repository
2. Create feature branch
3. Commit changes
4. Push to branch
5. Create Pull Request

## 📞 **Support**

Jika ada pertanyaan atau bug report:
- **GitHub Issues**: [Create Issue](https://github.com/TsabitahEl/Website-Toko-Online/issues)
- **Email**: info@kreasikita.com

## 📄 **License**

This project is open source and available under the [MIT License](LICENSE).

## 👨‍💻 **Author**

**TsabitahEl**
- GitHub: [@TsabitahEl](https://github.com/TsabitahEl)
- Repository: [Website-Toko-Online](https://github.com/TsabitahEl/Website-Toko-Online)

---

⭐ **Jika project ini membantu, berikan star di GitHub!** ⭐
