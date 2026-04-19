# Otobus360 V2

Laravel 12, Blade, Tailwind CSS, Alpine.js, MySQL, Redis ve Kafka tabanlı profesyonel otobüs bileti satış platformu.

## Öne Çıkan Özellikler
- OTP kodu ile e-posta doğrulamalı kayıt ve aktivasyon
- Redis tabanlı cache, session, queue ve koltuk lock yapısı
- Kafka uyumlu outbox mimarisi ve domain event akışı
- 2+1 ve 2+2 düzenlerde gerçek koltuk seçimi
- Kadın-erkek yan yana oturma kuralının frontend + backend doğrulaması
- Demo ödeme, PNR üretimi, bilet oluşturma ve iptal akışı
- Admin paneli, outbox izleme, audit log ve bildirim log ekranları

## Demo Hesaplar
- Admin: `admin@otobus.com` / `Admin123!`
- Kullanıcı: `kullanici@otobus.com` / `User123!`

## Hızlı Başlangıç
```powershell
docker compose up -d
Copy-Item .env.example .env
composer install
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Queue ve zamanlayıcı için ayrı terminaller:
```powershell
php artisan queue:work --queue=default,notifications,events
php artisan schedule:work
```

## Dokümantasyon
- [Mimari](docs/architecture.md)
- [Event Kataloğu](docs/event-catalog.md)
- [Git Workflow](docs/git-workflow.md)
- [Local Setup](docs/setup-local.md)

## Test
```powershell
php artisan test
```
