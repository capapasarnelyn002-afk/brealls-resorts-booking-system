<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentManagementController extends Controller
{
    /**
     * Display all payments
     */
    public function index()
    {
        $payments = Payment::with(['booking', 'recorder'])
            ->latest()
            ->paginate(10);

        return view('management.payments.index', compact('payments'));
    }

    /**
     * Store payment
     */
    public function store(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|string',
            'payment_date' => 'required|date',
            'status' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        // Prevent payment date earlier than booking check-in date
        if (
            strtotime($validated['payment_date']) <
            strtotime($booking->check_in_date)
        ) {
            return back()->withErrors([
                'payment_date' => 'Payment date cannot be earlier than the booking check-in date.'
            ]);
        }

        // Create payment
        Payment::create([
            'booking_id' => $booking->id,
            'payment_reference' => 'PAY-' . strtoupper(uniqid()),
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'payment_date' => $validated['payment_date'],
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? null,
            'recorded_by' => Auth::id(),
        ]);

        // Update booking payment totals
        $booking->paid_amount += $validated['amount'];

        if ($booking->paid_amount >= $booking->total_amount) {
            $booking->payment_status = 'paid';
        } elseif ($booking->paid_amount > 0) {
            $booking->payment_status = 'partial';
        } else {
            $booking->payment_status = 'unpaid';
        }

        $booking->save();

        return back()->with('success', 'Payment recorded successfully.');
    }
}