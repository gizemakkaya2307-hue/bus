# Git Workflow

## Başlangıç
- Repo kökünde `git init -b main` ile depo oluşturulur.
- Ana dal `main` olarak korunur.

## Branch Stratejisi
- Yeni iş kalemleri `feature/*`
- Hata düzeltmeleri `fix/*`
- Dokümantasyon işleri `docs/*`

## Commit Standardı
Conventional Commits önerilir:
- `feat: otp doğrulama akışını ekle`
- `fix: koltuk lock yarış durumunu düzelt`
- `docs: local kurulum rehberini güncelle`
- `test: outbox event testlerini ekle`

## Pull Request Kontrol Listesi
- Testler geçti mi?
- Migration var ise geri dönüşü tanımlandı mı?
- Türkçe UI ve validasyon metinleri kontrol edildi mi?
- Kadın-erkek yan yana kuralı backend tarafında doğrulandı mı?
- Queue / outbox / Kafka etkileri gözden geçirildi mi?

## Release Notu
- Etiket formatı: `v2.0.0`, `v2.0.1`
- Production öncesi `.env`, queue worker ve cron ayarları kontrol edilir.
