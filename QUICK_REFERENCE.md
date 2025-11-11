# 🚀 Quick Reference Card

## Installation (3 Commands)
```bash
mysql -u root -p < database_setup.sql
cp payment_config.example.php payment_config.php
mkdir logs && chmod 755 logs
```

## Configuration (Edit payment_config.php)
```php
NOW_API_KEY          → Your NOWPayments API key
CRYPTOMUS_MERCHANT_ID → Your Cryptomus Merchant ID
CRYPTOMUS_API_KEY    → Your Cryptomus API key
DB_PASS              → Your database password
```

## Test Credentials
```
Username: testuser
Password: test123
```

## File Structure
```
deposit.php              → Main deposit page
payment_config.php       → Configuration (create this!)
login.php               → User login
setup.php               → Diagnostic tool
database_setup.sql      → Database schema
logs/                   → IPN logs
```

## Troubleshooting Commands
```bash
# Check setup
http://yourdomain.com/setup.php

# View logs
tail -f logs/*.log

# Check database
mysql -u root -p marfbet -e "SHOW TABLES;"

# Check PHP
php -v && php -m | grep -E 'pdo|curl'

# Fix permissions
chmod 644 *.php && chmod 755 logs/
```

## Common Errors

### 500 Error
- Missing payment_config.php → Copy from example
- Database connection failed → Check credentials
- Missing PHP extensions → Install php-mysql php-curl

### Database Error
```bash
mysql -u root -p < database_setup.sql
```

### Session Error
```bash
sudo chmod 1733 /var/lib/php/sessions/
sudo systemctl restart apache2
```

## URLs to Configure
Replace `yourdomain.com` with your actual domain:
- NOW_SUCCESS_URL
- NOW_CANCEL_URL
- NOW_IPN_URL
- CRYPTOMUS_SUCCESS_URL
- CRYPTOMUS_FAIL_URL
- CRYPTOMUS_IPN_URL

## Security Checklist
- [ ] SSL certificate installed
- [ ] payment_config.php in .gitignore
- [ ] Error display disabled in production
- [ ] File permissions set correctly
- [ ] Database password changed
- [ ] Regular backups configured

## Testing Flow
1. Visit login.php
2. Login (testuser / test123)
3. Go to deposit.php
4. Enter amount ($10 minimum)
5. Select payment gateway
6. Complete payment

## Monitoring
```bash
# Watch transactions
mysql -u root -p marfbet -e "SELECT * FROM transactions ORDER BY created_at DESC LIMIT 5;"

# Watch logs
tail -f logs/*.log

# Check balances
mysql -u root -p marfbet -e "SELECT username, balance FROM users;"
```

## Support
1. Run setup.php diagnostic
2. Check logs/ directory
3. Review web server error logs
4. Verify database connection

---
**Need help?** Check README.md or INSTALLATION_GUIDE.md for detailed instructions.
