# Otobus360 V2 Event Kataloğu

## Identity Events
- `UserRegisteredPending`
  - kullanıcı kayıt oldu, hesap henüz aktif değil
- `UserVerificationCodeSent`
  - OTP kodu üretildi ve gönderim akışı başlatıldı
- `UserActivated`
  - kullanıcı OTP ile hesabını aktifleştirdi

## Search Events
- `TripSearchPerformed`
  - kullanıcı veya ziyaretçi sefer araması yaptı

## Booking Events
- `SeatHoldCreated`
  - koltuklar 10 dakikalık hold durumuna alındı
- `SeatHoldExpired`
  - süresi dolan hold temizlendi
- `BookingPassengersCaptured`
  - yolcu bilgileri kaydedildi
- `BookingConfirmed`
  - rezervasyon ödeme sonrası kesinleşti
- `BookingCancelled`
  - rezervasyon iptal edildi

## Payment Events
- `PaymentSimulated`
  - demo ödeme başarıyla işlendi

## Ticket Events
- `TicketIssued`
  - PNR ve bilet kayıtları üretildi

## Notification Events
- `NotificationDispatched`
  - sistem bir e-posta bildirimi gönderdi

## Topic Eşleşmesi
- `identity-events`
- `search-events`
- `booking-events`
- `payment-events`
- `ticket-events`
- `notification-events`
- `audit-events`
