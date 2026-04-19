# Seat Lock & Gender Rule Enhancement Plan

✅ Current system analyzed - already advanced! (mutex, lockForUpdate, forbidden_genders, expiry, tests).

## Information Gathered
- Backend: BookingService (mutex/transaction/validate/lock/create/confirm/expire), SeatEligibilityService (gender adjacent check same booking exception), SeatLayoutService (map/forbidden_genders).
- Frontend: Alpine seat map, forbidden check, Turkish errors, statuses/colors.
- Model: SeatLock expires_at.
- Rules/lock/UI/msgs all match requirements.

**Minimal Gaps:**
- Periodic expiry job (queue).
- UI lock timer per seat.
- Tests expand concurrency.

## Plan
**Backend:**
1. app/Jobs/ExpireExpiredSeatLocks.php: Query expired locks → delete → event.
2. app/Providers/EventServiceProvider.php: Schedule every minute.
3. BookingController.seats.store: Already BookingService.startBooking.
4. Add SeatLockService? (wrapper, if needed).

**Frontend:**
1. seats.blade.php: Per seat expiry timer (from seatMap lock.expires_at), visual lock (yellow timer).
2. Error shake on forbidden.

**Tests:**
1. tests/Feature/SeatLockConcurrencyTest.php: Parallel requests conflict.

**Dependent Files:**
- New: app/Jobs/ExpireExpiredSeatLocks.php
- Edit: resources/views/bookings/seats.blade.php (lock timer).
- Edit: app/Http/Controllers/BookingController.php (if needed).
- Schedule: app/Console/Kernel.php hourly clean.

**Followup:**
1. Create job/register schedule.
2. Enhance seat map with timers.
3. Add concurrency tests.
4. `php artisan queue:work` test expiry.

Approve plan?
