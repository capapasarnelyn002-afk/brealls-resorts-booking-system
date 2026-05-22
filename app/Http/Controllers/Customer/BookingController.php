<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(private BookingService $bookingService)
    {
    }

    public function index(Request $request): View
    {
        $bookings = Booking::with(['accommodation', 'payments'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('customer.bookings.index', compact('bookings'));
    }

    public function create(Request $request): View
    {
        $accommodation = null;

        if ($request->filled('accommodation')) {
            $accommodation = Accommodation::where('status', 'available')->findOrFail($request->integer('accommodation'));
        }

        $accommodations = Accommodation::where('status', 'available')
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        return view('customer.bookings.create', compact('accommodations', 'accommodation'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'accommodation_id' => ['required', 'exists:accommodations,id'],
            'guest_name' => ['required', 'string', 'max:255'],
            'guest_email' => ['required', 'email', 'max:255'],
            'guest_phone' => ['required', 'string', 'max:30'],
            'check_in_date' => ['required', 'date', 'after_or_equal:today'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
            'number_of_guests' => ['required', 'integer', 'min:1'],
            'special_requests' => ['nullable', 'string'],
        ]);

        $accommodation = Accommodation::findOrFail($validated['accommodation_id']);

        if ($validated['number_of_guests'] > $accommodation->capacity) {
            return back()->withInput()->with('error', 'The selected accommodation cannot hold this number of guests.');
        }

        $isAvailable = $this->bookingService->isAccommodationAvailable(
            $accommodation->id,
            $validated['check_in_date'],
            $validated['check_out_date']
        );

        if (! $isAvailable) {
            return back()->withInput()->with('error', 'This accommodation is not available for the selected dates.');
        }

        $validated['booking_reference'] = $this->bookingService->generateBookingReference();
        $validated['user_id'] = $request->user()->id;
        $validated['status'] = 'pending';
        $validated['total_amount'] = $this->bookingService->calculateTotal(
            $accommodation,
            $validated['check_in_date'],
            $validated['check_out_date']
        );

        $booking = Booking::create($validated);

        return redirect()->route('customer.bookings.show', $booking)->with('success', 'Reservation submitted successfully. Please wait for staff approval.');
    }

    public function show(Request $request, Booking $booking): View
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        $booking->load(['accommodation', 'payments']);

        return view('customer.bookings.show', compact('booking'));
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        if (! in_array($booking->status, ['pending', 'approved'], true)) {
            return back()->with('error', 'Only pending or approved reservations may be cancelled.');
        }

        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Reservation cancelled successfully.');
    }
}
