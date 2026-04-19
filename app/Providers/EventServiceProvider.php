<?php

namespace App\Providers;

use App\Events\Auth\UserActivated;
use App\Events\Auth\UserRegisteredPending;
use App\Events\Auth\UserVerificationCodeSent;
use App\Events\Booking\BookingCancelled;
use App\Events\Booking\BookingConfirmed;
use App\Events\Booking\BookingPassengersCaptured;
use App\Events\Booking\SeatHoldCreated;
use App\Events\Booking\SeatHoldExpired;
use App\Events\Notification\NotificationDispatched;
use App\Events\Payment\PaymentSimulated;
use App\Events\Search\TripSearchPerformed;
use App\Events\Ticketing\TicketIssued;
use App\Listeners\StoreDomainEventInOutbox;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        UserRegisteredPending::class => [StoreDomainEventInOutbox::class],
        UserVerificationCodeSent::class => [StoreDomainEventInOutbox::class],
        UserActivated::class => [StoreDomainEventInOutbox::class],
        TripSearchPerformed::class => [StoreDomainEventInOutbox::class],
        SeatHoldCreated::class => [StoreDomainEventInOutbox::class],
        SeatHoldExpired::class => [StoreDomainEventInOutbox::class],
        BookingPassengersCaptured::class => [StoreDomainEventInOutbox::class],
        BookingConfirmed::class => [StoreDomainEventInOutbox::class],
        BookingCancelled::class => [StoreDomainEventInOutbox::class],
        PaymentSimulated::class => [StoreDomainEventInOutbox::class],
        TicketIssued::class => [StoreDomainEventInOutbox::class],
        NotificationDispatched::class => [StoreDomainEventInOutbox::class],
    ];
}
