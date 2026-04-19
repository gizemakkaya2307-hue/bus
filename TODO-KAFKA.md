# Kafka Entegrasyon TODO

✅ Plan approved.

## Steps
- [ ] 1. config/kafka.php: Add seat-events, auth-events, notification-events, audit-events.
- [ ] 2. app/Events/Booking/SeatLocked.php (DomainEvent impl, aggregate Booking/seat_ids).
- [ ] 3. app/Events/Auth/EmailVerificationCodeSent.php, EmailVerifiedSuccessfully.php.
- [ ] 4. Services integrate: BookingService.startBooking → event(new SeatLocked($booking)).
- [ ] 5. EventServiceProvider: Listen events → StoreDomainEventInOutbox.
- [ ] 6. Consumer: app/Console/Commands/KafkaConsume.php (rdkafka or rest subscribe).
- [ ] 7. docker-compose.kafka.yml for local Redpanda (fallback Null).
- [ ] 8. .env.example KAFKA_*.
- [ ] 9. docs/setup-local.md Kafka notları.
- [ ] 10. README.md Kafka section.

Progress: ...
