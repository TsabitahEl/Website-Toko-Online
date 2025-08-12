# 🚀 Deployment Guide

## 📋 **Panduan Deploy KreasiKita**

### **Local Development**
1. **Clone repository:**
   ```bash
   git clone https://github.com/TsabitahEl/Website-Toko-Online.git
   cd Website-Toko-Online
   ```

2. **Setup XAMPP:**
   - Install XAMPP
   - Start Apache & MySQL
   - Akses: `http://localhost/Website-Toko-Online/`

3. **Database Setup:**
   ```sql
   -- Buat database
   CREATE DATABASE db_toko;
   
   -- Import file SQL
   -- Via phpMyAdmin: Import > Choose file > db_toko.sql
   ```

4. **Konfigurasi (jika perlu):**
   ```php
   // config.php
   $servername = "localhost";
   $username = "root";
   $password = "";
   $dbname = "db_toko";
   ```

### **Production Deployment**

#### **1. Shared Hosting (cPanel)**
```bash
# Upload via File Manager atau FTP
- Upload semua file ke public_html/
- Buat database di cPanel
- Import db_toko.sql
- Update config.php dengan detail hosting
```

#### **2. VPS/Dedicated Server**
```bash
# Via SSH
git clone https://github.com/TsabitahEl/Website-Toko-Online.git /var/www/html/
sudo chown -R www-data:www-data /var/www/html/
sudo chmod -R 755 /var/www/html/assets/images/products/

# Setup database
mysql -u root -p
CREATE DATABASE db_toko;
mysql -u root -p db_toko < db_toko.sql
```

### **Environment Configuration**

#### **Development (Local)**
```php
// config.php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "db_toko";
error_reporting(E_ALL); // Show all errors
```

#### **Production**
```php
// config.php
$servername = "your_host";
$username = "your_db_user";
$password = "your_db_password";
$dbname = "your_db_name";
error_reporting(0); // Hide errors from users
```

### **File Permissions**
```bash
# Upload folder harus writable
chmod 755 assets/images/products/

# Untuk keamanan
chmod 644 *.php
chmod 644 *.css
chmod 644 *.sql
```

### **Security Checklist**

#### **Before Production:**
- [ ] Update `config.php` dengan credentials production
- [ ] Set `error_reporting(0)` untuk hide errors
- [ ] Backup database secara berkala
- [ ] Enable HTTPS/SSL
- [ ] Update passwords default

#### **Regular Maintenance:**
- [ ] Backup database weekly
- [ ] Monitor disk space (folder uploads)
- [ ] Update PHP version
- [ ] Security scan reguler

### **Troubleshooting**

#### **Common Issues:**

**1. Database Connection Error**
```php
// Cek config.php credentials
// Pastikan MySQL service running
// Cek firewall rules
```

**2. File Upload Error**
```php
// Cek permission folder assets/images/products/
chmod 755 assets/images/products/
```

**3. Session Issues**
```php
// Cek PHP session configuration
// Pastikan session folder writable
```

### **Performance Optimization**

#### **For Production:**
1. **Enable PHP OPcache**
2. **Compress images** sebelum upload
3. **Enable Gzip** compression
4. **Use CDN** untuk static files
5. **Database indexing** untuk performa

#### **Monitoring:**
- **Server resources** (CPU, RAM, Disk)
- **Database performance**
- **Website uptime**
- **Security logs**

---

**🎉 Happy Deploying! 🚀**
