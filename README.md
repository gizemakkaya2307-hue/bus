# Otobus360 - Profesyonel Otobüs Bileti Platformu

Laravel 12 + Tailwind/Alpine + MySQL/Redis + Kafka (domain events/outbox).

**Özellikler:**
- Gerçekçi TR şehir/firma/otobüs/sefer verileri
- OTP e-posta doğrulama (rate limit/cooldown)
- Koltuk seçimi (2+1/2+2, kadın-erkek kuralı, lock/timeout)
- Full booking flow (seats→passengers→payment→PNR/tickets)
- Admin panel (metrics/CRUD/filter/users/bookings/payments)
- Kafka entegrasyonu (events → outbox → producer/consumer)

## Demo Hesaplar
**Admin:** `admin@otobus.com` / `Admin123!`
**Kullanıcı:** `kullanici@otobus.com` / `User123!`
**Bekleyen:** `bekleyen@otobus.com` / `Pending123!`

## Kurulum (Windows/PowerShell)

1. **DB/Redis:**
```
docker compose up -d mysql redis
```

2. **Kafka (opsiyonel):**
```
docker compose -f docker-compose.kafka.yml up -d
```

3. **Proje:**
```
git clone <repo>
cd bus
Copy-Item .env.example .env
composer install
php artisan key:generate
php artisan migrate --seed
npm ci
npm run build
php artisan serve
```

**Queue/Schedule (ayrı terminal):**
```
php artisan queue:work --queue=default,notifications
php artisan schedule:work
```

## .env Ayarları
```
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=otobus360
DB_USERNAME=root
DB_PASSWORD=root

REDIS_HOST=redis

MAIL_MAILER=log # or smtp/resend
RESEND_API_KEY=your_key

KAFKA_ENABLED=true
KAFKA_REST_PROXY_URL=http://127.0.0.1:8082
```

## Mimari
- **DDD Events:** DomainEvent → OutboxMessage → PublishJob → KafkaProducer (Null/RestProxy)
- **Booking:** SeatEligibilityService (gender rules), BookingService (mutex locks/transactions)
- **Auth:** Pending → OTP verify → Active (EmailVerificationService/Job/Mail)
- **Cache:** Dashboard metrics 45s TTL

## Test
```
php artisan test
php artisan test --filter Auth
php artisan test --filter Booking
```

Tests: Auth flow, OTP valid/invalid/expired, seat rules, booking/payment.

## Kafka Kullanımı
```
php artisan kafka:consume booking-events
php artisan queue:work # Outbox publishing
```

UI: localhost:8080

## E-posta Doğrulama Akışı
1. Kayıt → Pending user + code mail
2. OTP screen (timer/resend)
3. Verify → Active + auto-login
4. Pending login blocked.

## Git Workflow
**Branch Stratejisi:**
- `main`: Production
- `develop`: Staging
- `feature/xyz`: Özellik
- `hotfix/abc`: Acil fix

**Commit Convention:**
```
feat(auth): OTP timer UI
fix(seats): gender rule concurrency
docs: README kafka
```

**Komutlar:**
- `git status/add/commit/push/pull`
- `git branch/switch/merge/rebase`
- `git log/diff/reset/revert/tag`

See docs/git-workflow.md

## Production
```
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan queue:work supervisor
php artisan schedule:work cron
```

Demo hazır! 🚀
