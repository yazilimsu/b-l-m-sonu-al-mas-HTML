# Marfbet.io Payment System

Complete payment integration system with NOWPayments and Cryptomus gateways.

## 🚀 Features

- ✅ Dual payment gateway support (NOWPayments & Cryptomus)
- ✅ Secure session management
- ✅ Database transaction logging
- ✅ IPN/Webhook handlers
- ✅ Beautiful responsive UI
- ✅ Error handling and logging
- ✅ User authentication

## 📋 Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- cURL extension enabled
- PDO MySQL extension
- mod_rewrite (for Apache)

## 🛠️ Installation

### 1. Database Setup

```bash
# Import the database schema
mysql -u root -p < database_setup.sql
```

Or manually create the database:
- Open phpMyAdmin or MySQL client
- Create database named `marfbet`
- Import `database_setup.sql`

### 2. Configuration

Edit `payment_config.php` and add your API credentials:

```php
// NOWPayments Configuration
define('NOW_API_KEY', 'your_nowpayments_api_key');
define('NOW_SUCCESS_URL', 'https://yourdomain.com/payment_success.php');
define('NOW_CANCEL_URL', 'https://yourdomain.com/payment_cancel.php');
define('NOW_IPN_URL', 'https://yourdomain.com/nowpayments_ipn.php');

// Cryptomus Configuration
define('CRYPTOMUS_MERCHANT_ID', 'your_merchant_id');
define('CRYPTOMUS_API_KEY', 'your_api_key');
define('CRYPTOMUS_SUCCESS_URL', 'https://yourdomain.com/payment_success.php');
define('CRYPTOMUS_FAIL_URL', 'https://yourdomain.com/payment_cancel.php');
define('CRYPTOMUS_IPN_URL', 'https://yourdomain.com/cryptomus_ipn.php');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'marfbet');
define('DB_USER', 'root');
define('DB_PASS', 'your_password');
```

### 3. File Permissions

```bash
# Create logs directory
mkdir logs
chmod 755 logs

# Set proper permissions
chmod 644 *.php
chmod 755 .
```

### 4. Web Server Configuration

#### Apache (.htaccess)
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /
</IfModule>

# Security headers
<IfModule mod_headers.c>
    Header set X-Content-Type-Options "nosniff"
    Header set X-Frame-Options "SAMEORIGIN"
    Header set X-XSS-Protection "1; mode=block"
</IfModule>
```

#### Nginx
```nginx
location ~ \.php$ {
    fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
    fastcgi_index index.php;
    include fastcgi_params;
    fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
}
```

## 🔐 Testing

### Test Credentials
- **Username:** testuser
- **Password:** test123

### Test Flow
1. Visit `login.php`
2. Login with test credentials
3. Go to `deposit.php`
4. Enter amount and select payment gateway
5. Complete payment on gateway page

## 📁 File Structure

```
/vercel/sandbox/
├── deposit.php              # Main deposit page (form + processing)
├── payment_config.php       # Configuration file
├── login.php               # User authentication
├── payment_success.php     # Success page
├── payment_cancel.php      # Cancel/fail page
├── nowpayments_ipn.php    # NOWPayments webhook handler
├── cryptomus_ipn.php      # Cryptomus webhook handler
├── database_setup.sql     # Database schema
├── logs/                  # IPN logs directory
│   ├── nowpayments_ipn.log
│   └── cryptomus_ipn.log
└── README.md             # This file
```

## 🔧 Troubleshooting

### 500 Internal Server Error

**Common causes:**

1. **Missing configuration file**
   - Ensure `payment_config.php` exists
   - Check all constants are defined

2. **Database connection failed**
   - Verify database credentials in `payment_config.php`
   - Ensure MySQL service is running
   - Check database exists: `SHOW DATABASES;`

3. **PHP errors**
   - Check PHP error log: `tail -f /var/log/php_errors.log`
   - Enable error display temporarily:
     ```php
     ini_set('display_errors', 1);
     error_reporting(E_ALL);
     ```

4. **Missing PHP extensions**
   ```bash
   # Check installed extensions
   php -m | grep -E 'pdo|curl|json'
   
   # Install if missing (Ubuntu/Debian)
   sudo apt-get install php-mysql php-curl php-json
   ```

5. **File permissions**
   ```bash
   # Fix permissions
   chmod 644 *.php
   chmod 755 logs/
   ```

### Session Issues

```php
// Check session configuration
php -i | grep session
```

Ensure `session.save_path` is writable:
```bash
sudo chmod 1733 /var/lib/php/sessions
```

### API Connection Errors

1. **cURL not working**
   ```bash
   # Test cURL
   curl -I https://api.nowpayments.io
   ```

2. **SSL certificate issues**
   ```php
   // Temporary fix (not recommended for production)
   curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
   ```

3. **API credentials invalid**
   - Double-check API keys in `payment_config.php`
   - Test API keys with curl:
     ```bash
     curl -H "x-api-key: YOUR_KEY" https://api.nowpayments.io/v1/status
     ```

### Database Errors

```bash
# Check if database exists
mysql -u root -p -e "SHOW DATABASES LIKE 'marfbet';"

# Check tables
mysql -u root -p marfbet -e "SHOW TABLES;"

# Check user permissions
mysql -u root -p -e "SHOW GRANTS FOR 'root'@'localhost';"
```

## 🔒 Security Recommendations

1. **Never commit sensitive data**
   - Add `payment_config.php` to `.gitignore`
   - Use environment variables for production

2. **Enable HTTPS**
   - Payment gateways require HTTPS for IPN callbacks
   - Use Let's Encrypt for free SSL certificates

3. **Validate all inputs**
   - Already implemented in the code
   - Never trust user input

4. **Secure session configuration**
   ```php
   ini_set('session.cookie_httponly', 1);
   ini_set('session.cookie_secure', 1);
   ini_set('session.use_strict_mode', 1);
   ```

5. **Regular backups**
   ```bash
   # Backup database
   mysqldump -u root -p marfbet > backup_$(date +%Y%m%d).sql
   ```

## 📊 Monitoring

### Check IPN Logs
```bash
# NOWPayments logs
tail -f logs/nowpayments_ipn.log

# Cryptomus logs
tail -f logs/cryptomus_ipn.log
```

### Monitor Transactions
```sql
-- Recent transactions
SELECT * FROM transactions ORDER BY created_at DESC LIMIT 10;

-- Pending transactions
SELECT * FROM transactions WHERE status = 'pending';

-- User balances
SELECT id, username, balance FROM users;
```

## 🆘 Support

If you encounter issues:

1. Check PHP error logs
2. Check IPN logs in `logs/` directory
3. Verify database connection
4. Test API credentials
5. Check file permissions

## 📝 License

This is a proprietary payment system for Marfbet.io

---

**Last Updated:** November 11, 2025
