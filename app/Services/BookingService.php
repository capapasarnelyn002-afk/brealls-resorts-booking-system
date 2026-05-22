<?php

namespace App\Services;

use App\Models\Accommodation;
use App\Models\Booking;
use Carbon\Carbon;

class BookingService
{
    public function isAccommodationAvailable(int $accommodationId, string $checkIn, string $checkOut, ?int $ignoreBookingId = null): bool
    {
        $accommodation = Accommodation::find($accommodationId);

        if (! $accommodation || ! $accommodation->isAvailable()) {
            return false;
        }

        return ! Booking::query()
            ->where('accommodation_id', $accommodationId)
            ->whereIn('status', Booking::ACTIVE_STATUSES)
            ->when($ignoreBookingId, fn ($query) => $query->where('id', '!=', $ignoreBookingId))
            ->where(function ($query) use ($checkIn, $checkOut) {
                $query->where('check_in_date', '<', $checkOut)
                    ->where('check_out_date', '>', $checkIn);
            })
            ->exists();
    }

    public function calculateTotal(Accommodation $accommodation, string $checkIn, string $checkOut): float
    {
        $start = Carbon::parse($checkIn)->startOfDay();
        $end = Carbon::parse($checkOut)->startOfDay();
        $nights = max(1, $start->diffInDays($end));

        return $nights * (float) $accommodation->price_per_night;
    }

    public function generateBookingReference(): string
    {
        do {
            $reference = 'BR-' . now()->format('Ymd') . '-' . strtoupper(str()->random(6));
        } while (Booking::where('booking_reference', $reference)->exists());

        return $reference;
    }
}
