# 🚀 Marfbet.io Ödeme Sistemi - Kurulum Rehberi (Türkçe)

## Hızlı Başlangıç (5 Dakika)

### Adım 1: Veritabanı Kurulumu
```bash
# MySQL komut satırı ile
mysql -u root -p < database_setup.sql

# veya phpMyAdmin ile
# 1. phpMyAdmin'i açın
# 2. 'marfbet' adında yeni veritabanı oluşturun
# 3. database_setup.sql dosyasını içe aktarın
```

### Adım 2: Yapılandırma
```bash
# Örnek yapılandırma dosyasını kopyalayın
cp payment_config.example.php payment_config.php

# Yapılandırma dosyasını düzenleyin
nano payment_config.php
```

**payment_config.php dosyasında bu değerleri güncelleyin:**

```php
// NOWPayments API Anahtarı (https://nowpayments.io/ adresinden alın)
define('NOW_API_KEY', 'gerçek_api_anahtarınız');

// Cryptomus Kimlik Bilgileri (https://cryptomus.com/ adresinden alın)
define('CRYPTOMUS_MERCHANT_ID', 'merchant_id_niz');
define('CRYPTOMUS_API_KEY', 'api_anahtarınız');

// Tüm URL'leri kendi domain'inizle güncelleyin
define('NOW_SUCCESS_URL', 'https://DOMAININIZ.com/payment_success.php');
// ... diğer tüm URL'leri güncelleyin

// Veritabanı bilgileri
define('DB_HOST', 'localhost');
define('DB_NAME', 'marfbet');
define('DB_USER', 'root');
define('DB_PASS', 'veritabanı_şifreniz');
```

### Adım 3: Logs Klasörünü Oluşturun
```bash
mkdir logs
chmod 755 logs
```

### Adım 4: Kurulum Kontrolünü Çalıştırın
Tarayıcıda açın: `http://domaininiz.com/setup.php`

Bu kontrol edecek:
- ✅ PHP versiyonu ve eklentileri
- ✅ Yapılandırma dosyası
- ✅ Veritabanı bağlantısı
- ✅ Dosya izinleri

### Adım 5: Sistemi Test Edin
1. `http://domaininiz.com/login.php` adresini açın
2. Test kimlik bilgileriyle giriş yapın:
   - Kullanıcı adı: `testuser`
   - Şifre: `test123`
3. Test para yatırma işlemi yapın

---

## 🔧 Sorun Giderme

### 500 Internal Server Error Hatası

**Olası Nedenler ve Çözümler:**

#### 1. payment_config.php Dosyası Eksik
```bash
# Dosyanın var olduğunu kontrol edin
ls -la payment_config.php

# Yoksa örnek dosyadan kopyalayın
cp payment_config.example.php payment_config.php
```

#### 2. Veritabanı Bağlantı Hatası
```bash
# MySQL'in çalıştığını kontrol edin
sudo systemctl status mysql

# Veritabanının var olduğunu kontrol edin
mysql -u root -p -e "SHOW DATABASES LIKE 'marfbet';"

# Veritabanı yoksa oluşturun
mysql -u root -p < database_setup.sql
```

#### 3. PHP Eklentileri Eksik
```bash
# Yüklü eklentileri kontrol edin
php -m | grep -E 'pdo|curl|json'

# Eksik eklentileri yükleyin (Ubuntu/Debian)
sudo apt-get update
sudo apt-get install php-mysql php-curl php-json php-mbstring

# Apache'yi yeniden başlatın
sudo systemctl restart apache2
```

#### 4. Dosya İzinleri Yanlış
```bash
# Doğru izinleri ayarlayın
chmod 644 *.php
chmod 755 .
chmod 755 logs/
chmod 600 payment_config.php
```

#### 5. PHP Hata Loglarını Kontrol Edin
```bash
# Ubuntu/Debian
tail -f /var/log/apache2/error.log

# CentOS/RHEL
tail -f /var/log/httpd/error_log

# Nginx
tail -f /var/log/nginx/error.log
```

### Veritabanı Bağlantı Hatası

**Kontrol Listesi:**
```bash
# 1. MySQL çalışıyor mu?
sudo systemctl status mysql

# 2. Veritabanı var mı?
mysql -u root -p -e "SHOW DATABASES;"

# 3. Tablolar oluşturulmuş mu?
mysql -u root -p marfbet -e "SHOW TABLES;"

# 4. Kullanıcı izinleri doğru mu?
mysql -u root -p -e "SHOW GRANTS FOR 'root'@'localhost';"
```

**Çözüm:**
```bash
# Veritabanını yeniden oluşturun
mysql -u root -p < database_setup.sql

# payment_config.php'de şifrenizi kontrol edin
nano payment_config.php
```

### Session Hataları

```bash
# Session klasörü izinlerini kontrol edin
ls -la /var/lib/php/sessions/

# İzinleri düzeltin
sudo chmod 1733 /var/lib/php/sessions/

# Apache'yi yeniden başlatın
sudo systemctl restart apache2
```

### API Bağlantı Hataları

#### NOWPayments Hatası
```bash
# API anahtarını test edin
curl -H "x-api-key: API_ANAHTARINIZ" https://api.nowpayments.io/v1/status

# Yanıt 200 OK olmalı
```

**Yaygın Hatalar:**
- `401 Unauthorized` → API anahtarı yanlış
- `403 Forbidden` → API anahtarı geçersiz
- `Connection timeout` → Firewall veya cURL sorunu

#### Cryptomus Hatası
```bash
# API bağlantısını test edin
curl -I https://api.cryptomus.com/v1/payment
```

**Yaygın Hatalar:**
- `Invalid signature` → API anahtarı veya Merchant ID yanlış
- `Invalid currency` → Para birimi desteklenmiyor
- `Amount too low` → Minimum tutar 10 USD

### IPN (Webhook) Çalışmıyor

**Kontrol Listesi:**
- [ ] IPN URL'si herkese açık (localhost değil)
- [ ] HTTPS kullanılıyor (HTTP değil)
- [ ] Logs klasörü yazılabilir
- [ ] API imzası doğru

**Test:**
```bash
# IPN URL'sini test edin
curl -X POST https://domaininiz.com/nowpayments_ipn.php \
  -H "Content-Type: application/json" \
  -d '{"order_id":"test","payment_status":"finished"}'

# Logları kontrol edin
tail -f logs/nowpayments_ipn.log
```

---

## 📋 Gereksinimler

### Sunucu Gereksinimleri
- **PHP:** 7.4 veya üzeri (8.0+ önerilir)
- **MySQL:** 5.7 veya üzeri (8.0+ önerilir)
- **Web Sunucusu:** Apache 2.4+ veya Nginx 1.18+
- **SSL Sertifikası:** Canlı ortam için gerekli (HTTPS)

### Gerekli PHP Eklentileri
- pdo
- pdo_mysql
- curl
- json
- mbstring

---

## 📁 Dosya Yapısı

```
/vercel/sandbox/
├── deposit.php              # Ana para yatırma sayfası
├── payment_config.php       # Yapılandırma dosyası (oluşturmanız gerekir)
├── payment_config.example.php  # Yapılandırma örneği
├── login.php               # Kullanıcı girişi
├── payment_success.php     # Başarılı ödeme sayfası
├── payment_cancel.php      # İptal/hata sayfası
├── nowpayments_ipn.php    # NOWPayments webhook
├── cryptomus_ipn.php      # Cryptomus webhook
├── database_setup.sql     # Veritabanı şeması
├── setup.php              # Kurulum kontrol aracı
├── logs/                  # IPN logları
│   ├── nowpayments_ipn.log
│   └── cryptomus_ipn.log
├── README.md             # İngilizce dokümantasyon
├── INSTALLATION_GUIDE.md # Detaylı kurulum rehberi (İngilizce)
└── KURULUM_REHBERI.md   # Bu dosya (Türkçe)
```

---

## 🔒 Güvenlik Önerileri

### Canlı Ortama Geçmeden Önce

1. **SSL Sertifikası Yükleyin**
   ```bash
   # Let's Encrypt ile ücretsiz SSL
   sudo apt-get install certbot python3-certbot-apache
   sudo certbot --apache -d domaininiz.com
   ```

2. **Hata Gösterimini Kapatın**
   ```php
   // deposit.php başına ekleyin
   ini_set('display_errors', 0);
   error_reporting(0);
   ```

3. **Güvenli Session Ayarları**
   ```php
   ini_set('session.cookie_httponly', 1);
   ini_set('session.cookie_secure', 1);
   ini_set('session.use_strict_mode', 1);
   ```

4. **Hassas Dosyaları Koruyun**
   ```bash
   # .gitignore dosyasına ekleyin
   echo "payment_config.php" >> .gitignore
   echo "logs/" >> .gitignore
   ```

5. **Düzenli Yedekleme**
   ```bash
   # Veritabanı yedeği
   mysqldump -u root -p marfbet > backup_$(date +%Y%m%d).sql
   gzip backup_*.sql
   ```

---

## 🧪 Test Etme

### Test Kullanıcısı
- **Kullanıcı Adı:** testuser
- **Şifre:** test123
- **Başlangıç Bakiyesi:** $100.00

### Test Senaryosu
1. `login.php` sayfasına gidin
2. Test kullanıcısı ile giriş yapın
3. `deposit.php` sayfasına gidin
4. Tutar girin (minimum $10)
5. Ödeme yöntemi seçin
6. Ödeme sayfasına yönlendirildiğinizi kontrol edin

### Logları İzleme
```bash
# Tüm logları canlı izleyin
tail -f logs/*.log

# Sadece NOWPayments
tail -f logs/nowpayments_ipn.log

# Sadece Cryptomus
tail -f logs/cryptomus_ipn.log
```

### Veritabanını Kontrol Etme
```sql
-- Son işlemler
SELECT * FROM transactions ORDER BY created_at DESC LIMIT 10;

-- Bekleyen işlemler
SELECT * FROM transactions WHERE status = 'pending';

-- Kullanıcı bakiyeleri
SELECT id, username, balance FROM users;
```

---

## 📞 Destek

### Yardım Alma

1. **Kurulum kontrolünü çalıştırın:** `http://domaininiz.com/setup.php`
2. **Logları inceleyin:** `logs/` klasörünü kontrol edin
3. **PHP hatalarını kontrol edin:** Web sunucusu hata loglarını inceleyin
4. **Veritabanını test edin:** Bağlantı ve tabloları doğrulayın

### Faydalı Komutlar

```bash
# PHP versiyonu ve eklentileri
php -v
php -m

# Veritabanı bağlantısını test et
mysql -u root -p -e "SELECT 1"

# Web sunucusu durumu
sudo systemctl status apache2

# Canlı loglar
tail -f /var/log/apache2/error.log
tail -f logs/*.log

# Dosya izinleri
ls -la

# cURL testi
curl -I https://api.nowpayments.io
```

---

## ✅ Kurulum Sonrası Kontrol Listesi

- [ ] Veritabanı oluşturuldu ve tablolar içe aktarıldı
- [ ] Yapılandırma dosyası oluşturuldu ve güncellendi
- [ ] API kimlik bilgileri yapılandırıldı
- [ ] Tüm URL'ler kendi domain'inizle güncellendi
- [ ] Logs klasörü oluşturuldu ve yazılabilir
- [ ] Kurulum kontrolü tüm yeşil işaretleri gösteriyor
- [ ] Test girişi çalışıyor
- [ ] Para yatırma formu yükleniyor
- [ ] SSL sertifikası yüklendi (canlı ortam)
- [ ] IPN URL'leri ödeme gateway'lerinde yapılandırıldı
- [ ] Yedekleme yapılandırıldı
- [ ] İzleme kuruldu

---

## 🎯 Önemli Notlar

1. **Localhost'ta Test:**
   - IPN callback'ler localhost'ta çalışmaz
   - ngrok veya benzeri bir servis kullanın
   - Veya doğrudan canlı sunucuda test edin

2. **Minimum Tutar:**
   - NOWPayments: $10 USD
   - Cryptomus: $10 USD

3. **Desteklenen Para Birimleri:**
   - NOWPayments: 100+ kripto para
   - Cryptomus: USDT, BTC, ETH, vb.

4. **İşlem Süreleri:**
   - Kripto ödemeler: 10-60 dakika
   - Kart ödemeleri: Anında

5. **Komisyonlar:**
   - Her gateway'in kendi komisyon yapısı var
   - API dokümantasyonlarını kontrol edin

---

**Kurulum tamamlandı! 🎉**

Sistemi kullanmaya başlamak için `http://domaininiz.com/login.php` adresini ziyaret edin.

**Başarılar dileriz!** 🚀
