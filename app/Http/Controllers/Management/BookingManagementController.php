<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingManagementController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $bookings = Booking::with(['customer', 'accommodation', 'payments'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('management.bookings.index', compact('bookings', 'status'));
    }

    public function show(Booking $booking): View
    {
        $booking->load(['customer', 'accommodation', 'payments.recorder']);
        return view('management.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected', 'cancelled'])],
        ]);

        if (! in_array($booking->status, ['pending', 'approved'], true)) {
            return back()->with('error', 'Only pending or approved bookings can be updated through this action.');
        }

        $booking->update([
            'status' => $validated['status'],
            'approved_by' => $validated['status'] === 'approved' ? $request->user()->id : $booking->approved_by,
        ]);

        return back()->with('success', 'Booking status updated successfully.');
    }

    public function checkIn(Request $request, Booking $booking): RedirectResponse
    {
        if ($booking->status !== 'approved') {
            return back()->with('error', 'Only approved bookings can be checked in.');
        }

        $booking->update([
            'status' => 'checked_in',
            'checked_in_at' => now(),
        ]);

        return back()->with('success', 'Guest checked in successfully.');
    }

    public function checkOut(Request $request, Booking $booking): RedirectResponse
    {
        if ($booking->status !== 'checked_in') {
            return back()->with('error', 'Only checked-in bookings can be checked out.');
        }

        $booking->update([
            'status' => 'checked_out',
            'checked_out_at' => now(),
        ]);

        return back()->with('success', 'Guest checked out successfully.');
    }
}
