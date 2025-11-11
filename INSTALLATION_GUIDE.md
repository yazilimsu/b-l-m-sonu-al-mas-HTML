# 🚀 Marfbet.io Payment System - Installation Guide

## Quick Start (5 Minutes)

### Step 1: Database Setup
```bash
# Option A: Using MySQL command line
mysql -u root -p < database_setup.sql

# Option B: Using phpMyAdmin
# 1. Open phpMyAdmin
# 2. Create new database named 'marfbet'
# 3. Import database_setup.sql file
```

### Step 2: Configuration
```bash
# Copy the example configuration
cp payment_config.example.php payment_config.php

# Edit the configuration file
nano payment_config.php
# or
vim payment_config.php
```

**Update these values in payment_config.php:**

```php
// NOWPayments API Key (get from https://nowpayments.io/)
define('NOW_API_KEY', 'your_actual_api_key');

// Cryptomus Credentials (get from https://cryptomus.com/)
define('CRYPTOMUS_MERCHANT_ID', 'your_merchant_id');
define('CRYPTOMUS_API_KEY', 'your_api_key');

// Update all URLs with your domain
define('NOW_SUCCESS_URL', 'https://YOURDOMAIN.com/payment_success.php');
// ... update all other URLs

// Database credentials
define('DB_HOST', 'localhost');
define('DB_NAME', 'marfbet');
define('DB_USER', 'root');
define('DB_PASS', 'your_database_password');
```

### Step 3: Create Logs Directory
```bash
mkdir logs
chmod 755 logs
```

### Step 4: Run Setup Diagnostic
Open in browser: `http://yourdomain.com/setup.php`

This will check:
- ✅ PHP version and extensions
- ✅ Configuration file
- ✅ Database connection
- ✅ File permissions

### Step 5: Test the System
1. Open `http://yourdomain.com/login.php`
2. Login with test credentials:
   - Username: `testuser`
   - Password: `test123`
3. Try making a test deposit

---

## 📋 Detailed Requirements

### Server Requirements
- **PHP:** 7.4 or higher (8.0+ recommended)
- **MySQL:** 5.7 or higher (8.0+ recommended)
- **Web Server:** Apache 2.4+ or Nginx 1.18+
- **SSL Certificate:** Required for production (payment gateways need HTTPS)

### Required PHP Extensions
```bash
# Check if extensions are installed
php -m | grep -E 'pdo|curl|json|mbstring'

# Install missing extensions (Ubuntu/Debian)
sudo apt-get update
sudo apt-get install php-mysql php-curl php-json php-mbstring

# Install missing extensions (CentOS/RHEL)
sudo yum install php-mysqlnd php-curl php-json php-mbstring

# Restart web server
sudo systemctl restart apache2
# or
sudo systemctl restart nginx
```

---

## 🔧 Configuration Details

### Getting API Credentials

#### NOWPayments
1. Visit https://nowpayments.io/
2. Sign up for an account
3. Go to Settings → API Keys
4. Copy your API key
5. Set up IPN callback URL: `https://yourdomain.com/nowpayments_ipn.php`

#### Cryptomus
1. Visit https://cryptomus.com/
2. Create a merchant account
3. Go to Settings → API
4. Copy Merchant ID and API Key
5. Set up webhook URL: `https://yourdomain.com/cryptomus_ipn.php`

### URL Configuration
Replace `yourdomain.com` with your actual domain in all URLs:

```php
// Success page (where users go after successful payment)
define('NOW_SUCCESS_URL', 'https://yourdomain.com/payment_success.php');

// Cancel page (where users go if they cancel payment)
define('NOW_CANCEL_URL', 'https://yourdomain.com/payment_cancel.php');

// IPN URL (where payment gateway sends notifications)
define('NOW_IPN_URL', 'https://yourdomain.com/nowpayments_ipn.php');
```

**Important:** IPN URLs must be:
- Publicly accessible (not localhost)
- Using HTTPS (SSL certificate required)
- Not behind authentication

---

## 🗄️ Database Setup

### Manual Database Creation

```sql
-- Create database
CREATE DATABASE marfbet CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Use the database
USE marfbet;

-- Create users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    balance DECIMAL(10, 2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create transactions table
CREATE TABLE transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_id VARCHAR(100) NOT NULL UNIQUE,
    amount DECIMAL(10, 2) NOT NULL,
    gateway VARCHAR(20) NOT NULL,
    status ENUM('pending', 'completed', 'failed', 'cancelled') DEFAULT 'pending',
    invoice_url TEXT,
    payment_id VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_order_id (order_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create test user (password: test123)
INSERT INTO users (username, email, password, balance) 
VALUES ('testuser', 'test@marfbet.io', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 100.00);
```

### Verify Database Setup

```bash
# Connect to MySQL
mysql -u root -p

# Check database
SHOW DATABASES LIKE 'marfbet';

# Use database
USE marfbet;

# Check tables
SHOW TABLES;

# Check test user
SELECT * FROM users;
```

---

## 🌐 Web Server Configuration

### Apache Configuration

Create `.htaccess` file:

```apache
# Enable rewrite engine
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /
    
    # Redirect to HTTPS (production only)
    # RewriteCond %{HTTPS} off
    # RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
</IfModule>

# Security headers
<IfModule mod_headers.c>
    Header set X-Content-Type-Options "nosniff"
    Header set X-Frame-Options "SAMEORIGIN"
    Header set X-XSS-Protection "1; mode=block"
    Header set Referrer-Policy "strict-origin-when-cross-origin"
</IfModule>

# Protect sensitive files
<FilesMatch "^(payment_config\.php|database_setup\.sql)$">
    Order allow,deny
    Deny from all
</FilesMatch>

# Disable directory listing
Options -Indexes

# PHP settings
<IfModule mod_php7.c>
    php_value upload_max_filesize 10M
    php_value post_max_size 10M
    php_value max_execution_time 300
    php_value max_input_time 300
</IfModule>
```

### Nginx Configuration

Add to your server block:

```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /var/www/html;
    index index.php index.html;

    # PHP processing
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }

    # Security headers
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-XSS-Protection "1; mode=block" always;

    # Protect sensitive files
    location ~ ^/(payment_config\.php|database_setup\.sql) {
        deny all;
        return 404;
    }

    # Disable directory listing
    autoindex off;

    # Logs
    access_log /var/log/nginx/marfbet_access.log;
    error_log /var/log/nginx/marfbet_error.log;
}
```

---

## 🔒 Security Checklist

### Before Going Live

- [ ] Change default database password
- [ ] Update all API keys with production credentials
- [ ] Enable HTTPS (SSL certificate)
- [ ] Update all URLs to use HTTPS
- [ ] Set proper file permissions (644 for files, 755 for directories)
- [ ] Add `payment_config.php` to `.gitignore`
- [ ] Disable error display in production:
  ```php
  ini_set('display_errors', 0);
  error_reporting(0);
  ```
- [ ] Enable secure session settings:
  ```php
  ini_set('session.cookie_httponly', 1);
  ini_set('session.cookie_secure', 1);
  ini_set('session.use_strict_mode', 1);
  ```
- [ ] Set up regular database backups
- [ ] Configure firewall rules
- [ ] Set up monitoring and alerts

### File Permissions

```bash
# Set correct permissions
chmod 644 *.php
chmod 755 .
chmod 755 logs/
chmod 600 payment_config.php

# Verify permissions
ls -la
```

---

## 🧪 Testing

### Local Testing (Development)

For local testing without HTTPS:
1. Use test mode in payment gateways
2. Use ngrok or similar for IPN callbacks:
   ```bash
   ngrok http 80
   # Use the ngrok URL for IPN callbacks
   ```

### Production Testing

1. **Test with small amounts first**
2. **Verify IPN callbacks are working:**
   ```bash
   tail -f logs/nowpayments_ipn.log
   tail -f logs/cryptomus_ipn.log
   ```
3. **Check database updates:**
   ```sql
   SELECT * FROM transactions ORDER BY created_at DESC LIMIT 5;
   SELECT * FROM users WHERE id = 1;
   ```

---

## 🐛 Troubleshooting

### Common Issues

#### 1. 500 Internal Server Error

**Check PHP error log:**
```bash
# Ubuntu/Debian
tail -f /var/log/apache2/error.log

# CentOS/RHEL
tail -f /var/log/httpd/error_log

# Nginx
tail -f /var/log/nginx/error.log
```

**Common causes:**
- Missing `payment_config.php`
- Syntax error in PHP files
- Missing PHP extensions
- Database connection failed

#### 2. Database Connection Failed

```bash
# Test database connection
mysql -u root -p -e "USE marfbet; SHOW TABLES;"

# Check MySQL is running
sudo systemctl status mysql
# or
sudo systemctl status mariadb
```

#### 3. Session Issues

```bash
# Check session directory permissions
ls -la /var/lib/php/sessions/

# Fix permissions
sudo chmod 1733 /var/lib/php/sessions/
```

#### 4. IPN Not Working

**Checklist:**
- [ ] IPN URL is publicly accessible
- [ ] Using HTTPS (not HTTP)
- [ ] Logs directory is writable
- [ ] Check IPN logs for errors
- [ ] Verify API signature/key is correct

**Test IPN manually:**
```bash
# Test NOWPayments IPN
curl -X POST https://yourdomain.com/nowpayments_ipn.php \
  -H "Content-Type: application/json" \
  -d '{"order_id":"test","payment_status":"finished"}'

# Check logs
tail logs/nowpayments_ipn.log
```

---

## 📊 Monitoring

### Check System Status

```bash
# Check recent transactions
mysql -u root -p marfbet -e "SELECT * FROM transactions ORDER BY created_at DESC LIMIT 10;"

# Check pending transactions
mysql -u root -p marfbet -e "SELECT * FROM transactions WHERE status='pending';"

# Check user balances
mysql -u root -p marfbet -e "SELECT id, username, balance FROM users;"

# Monitor IPN logs
tail -f logs/*.log
```

### Set Up Automated Backups

```bash
# Create backup script
cat > /usr/local/bin/backup_marfbet.sh << 'EOF'
#!/bin/bash
BACKUP_DIR="/backups/marfbet"
DATE=$(date +%Y%m%d_%H%M%S)
mkdir -p $BACKUP_DIR
mysqldump -u root -p'YOUR_PASSWORD' marfbet > $BACKUP_DIR/marfbet_$DATE.sql
gzip $BACKUP_DIR/marfbet_$DATE.sql
# Keep only last 7 days
find $BACKUP_DIR -name "*.sql.gz" -mtime +7 -delete
EOF

chmod +x /usr/local/bin/backup_marfbet.sh

# Add to crontab (daily at 2 AM)
crontab -e
# Add: 0 2 * * * /usr/local/bin/backup_marfbet.sh
```

---

## 📞 Support

### Getting Help

1. **Check setup diagnostic:** `http://yourdomain.com/setup.php`
2. **Review logs:** Check `logs/` directory
3. **Check PHP errors:** Review web server error logs
4. **Test database:** Verify connection and tables exist

### Useful Commands

```bash
# Check PHP version and extensions
php -v
php -m

# Test database connection
mysql -u root -p -e "SELECT 1"

# Check web server status
sudo systemctl status apache2
sudo systemctl status nginx

# View real-time logs
tail -f /var/log/apache2/error.log
tail -f logs/*.log

# Check file permissions
ls -la

# Test cURL
curl -I https://api.nowpayments.io
```

---

## ✅ Post-Installation Checklist

- [ ] Database created and tables imported
- [ ] Configuration file created and updated
- [ ] API credentials configured
- [ ] All URLs updated with your domain
- [ ] Logs directory created and writable
- [ ] Setup diagnostic shows all green checks
- [ ] Test login works (testuser / test123)
- [ ] Test deposit form loads
- [ ] SSL certificate installed (production)
- [ ] IPN URLs configured in payment gateways
- [ ] Backups configured
- [ ] Monitoring set up

---

**Installation complete! 🎉**

Visit `http://yourdomain.com/login.php` to start using the system.
