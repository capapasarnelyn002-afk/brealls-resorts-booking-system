<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    /**
     * Store payment record
     */
    public function store(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'method' => ['required', 'string'],
            'status' => ['required', 'string'],
            'payment_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
            'receipt_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        /*
        |--------------------------------------------------------------------------
        | CHECK PAYMENT DATE
        |--------------------------------------------------------------------------
        | Make sure payment date matches booking date range
        */

        $checkIn = strtotime($booking->check_in_date);
        $checkOut = strtotime($booking->check_out_date);
        $paymentDate = strtotime($validated['payment_date']);

        if ($paymentDate < $checkIn || $paymentDate > $checkOut) {
            return back()->withErrors([
                'payment_date' => 'Payment date must match the booking dates.',
            ])->withInput();
        }

        /*
        |--------------------------------------------------------------------------
        | UPLOAD RECEIPT IMAGE
        |--------------------------------------------------------------------------
        */

        $receiptPath = null;

        if ($request->hasFile('receipt_image')) {

            // CREATE FOLDER IF NOT EXISTS
            if (!Storage::disk('public')->exists('receipts')) {
                Storage::disk('public')->makeDirectory('receipts');
            }

            $receiptPath = $request->file('receipt_image')
                ->store('receipts', 'public');
        }

        /*
        |--------------------------------------------------------------------------
        | AUTO STATUS FOR GCASH
        |--------------------------------------------------------------------------
        */

        $paymentStatus = $validated['status'];

        if (
            strtolower($validated['method']) === 'gcash'
            && $receiptPath
        ) {
            $paymentStatus = 'paid';
        }

        /*
        |--------------------------------------------------------------------------
        | CREATE PAYMENT
        |--------------------------------------------------------------------------
        */

        Payment::create([
            'booking_id' => $booking->id,
            'reference' => 'PAY-' . strtoupper(uniqid()),
            'amount' => $validated['amount'],
            'method' => $validated['method'],
            'payment_date' => $validated['payment_date'],
            'status' => $paymentStatus,
            'notes' => $validated['notes'],
            'receipt_image' => $receiptPath,
            'recorded_by' => Auth::id(),
        ]);

        /*
        |--------------------------------------------------------------------------
        | UPDATE BOOKING PAYMENT STATUS
        |--------------------------------------------------------------------------
        */

        if (
            strtolower($validated['method']) === 'gcash'
            && $receiptPath
        ) {
            $booking->update([
                'payment_status' => 'Paid via GCash',
                'payment_method' => 'GCash',
            ]);
        } else {
            $booking->update([
                'payment_status' => ucfirst($paymentStatus),
                'payment_method' => ucfirst($validated['method']),
            ]);
        }

        return redirect()
            ->back()
            ->with('success', 'Payment recorded successfully.');
    }
}