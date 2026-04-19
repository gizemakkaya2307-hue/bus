# Otobus360 V2 Mimari Özeti

## Yaklaşım
Otobus360 V2, Laravel üzerinde modüler monolit olarak kurgulanmıştır. MVC yapısı korunur; iş kuralları ve operasyonel kararlar service layer içine taşınır. Sistem, kritik rezervasyon işlemlerini senkron transaction içinde çözer; analitik ve entegrasyon ihtiyaçlarını outbox + Kafka akışı ile asenkron olarak yayınlar.

## Katmanlar
- `app/Http/Controllers`: kullanıcı ve admin HTTP giriş noktaları
- `app/Http/Requests`: Türkçe doğrulama kuralları
- `app/Services/Auth`: kayıt, OTP üretimi, OTP doğrulama
- `app/Services/Booking`: rezervasyon, koltuk tutma, ödeme, iptal
- `app/Services/Infrastructure`: outbox ve audit kayıtları
- `app/Services/Notification`: bildirim loglama
- `app/Events`: domain event tanımları
- `app/Listeners`: event sonrası outbox ve audit işlemleri
- `app/Jobs`: Redis queue üzerinde çalışan arka plan işleri
- `app/Kafka`: Kafka producer soyutlamaları

## Kritik Senkron Akışlar
- Kayıt: kullanıcı `pending_verification` durumunda oluşturulur, OTP üretilir.
- Koltuk tutma: Redis lock + DB unique + transaction + `lockForUpdate()`.
- Yolcu bilgisi: seçilen koltuklar ve cinsiyet kuralı tekrar doğrulanır.
- Demo ödeme: ödeme kaydı, PNR ve bilet oluşturma tek transaction içinde yapılır.
- İptal: bilet, ödeme ve rezervasyon durumları birlikte güncellenir.

## Asenkron Akış
1. Domain event oluşur.
2. Aynı request/transaction içinde `outbox_messages` tablosuna yazılır.
3. `PublishOutboxMessageJob` Redis queue üzerinden çalışır.
4. Kafka producer, event’i ilgili topic’e yayınlar.
5. Audit ve bildirim kayıtları ayrıca izlenebilir.

## Güvenlik ve Doğruluk
- Kadın-erkek yan yana kuralı backend tarafında tek kaynak olarak `SeatEligibilityService` içinde uygulanır.
- Aynı koltuğun iki kez satılması üç katmanla önlenir:
  - Redis distributed lock
  - `trip_seat_locks` unique constraint
  - transaction içi `lockForUpdate()`
- OTP kayıt akışı doğrudan login açmaz; hesap yalnız doğru kod ile aktifleşir.
