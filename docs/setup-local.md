# Local Kurulum

## 1. Altyapıyı Başlat
```powershell
docker compose up -d
```

Bu komut şu servisleri ayağa kaldırır:
- MySQL: `127.0.0.1:3306`
- Redis: `127.0.0.1:6379`
- Kafka: `127.0.0.1:9092`
- Kafka REST Proxy: `127.0.0.1:8082`
- Mailpit SMTP: `127.0.0.1:1025`
- Mailpit UI: `http://127.0.0.1:8025`

## 2. Laravel Ortamını Hazırla
```powershell
Copy-Item .env.example .env
php artisan key:generate
composer install
npm install
```

## 3. Veritabanı ve Seed
```powershell
php artisan migrate --seed
```

## 4. Uygulamayı Çalıştır
```powershell
php artisan serve
php artisan queue:work --queue=default,notifications,events
php artisan schedule:work
npm run dev
```

## 5. Demo Hesaplar
- Admin: `admin@otobus.com / Admin123!`
- Kullanıcı: `kullanici@otobus.com / User123!`

## 6. OTP ve Mail Testi
- Yeni bir hesap açın
- Mailpit arayüzünden OTP kodunu görüntüleyin
- `/kayit/dogrulama` ekranında kodu girin

## 7. Kafka Notu
- Uygulama varsayılan olarak `KAFKA_ENABLED=false` gelir.
- Kafka’ya gerçek yayın yapmak için `.env` içinde `KAFKA_ENABLED=true` yapın.
- Producer, REST Proxy üzerinden yayın yapar.
