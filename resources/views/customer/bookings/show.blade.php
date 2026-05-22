@extends('layouts.app')

@section('content')

<div class="card">

    <div style="
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:20px;
    ">

        <h1>
            Reservation {{ $booking->reference_number }}
        </h1>

        <a href="{{ route('customer.bookings.index') }}"
           class="btn secondary">
            Back
        </a>

    </div>

    <div class="card">

        <h3>Booking Details</h3>

        <p>
            <strong>Accommodation:</strong>
            {{ $booking->accommodation->name }}
        </p>

        <p>
            <strong>Type:</strong>
            {{ ucfirst($booking->accommodation->type) }}
        </p>

        <p>
            <strong>Dates:</strong>
            {{ \Carbon\Carbon::parse($booking->check_in_date)->format('M d, Y') }}
            -
            {{ \Carbon\Carbon::parse($booking->check_out_date)->format('M d, Y') }}
        </p>

        <p>
            <strong>Guests:</strong>
            {{ $booking->number_of_guests }}
        </p>

        <p>
            <strong>Status:</strong>

            <span class="badge">
                {{ ucfirst($booking->status) }}
            </span>
        </p>

        <p>
            <strong>Total:</strong>
            @peso($booking->total_amount)
        </p>

        <p>
            <strong>Paid:</strong>
            @peso($booking->paid_amount)
        </p>

        <p>
            <strong>Balance:</strong>
            @peso($booking->balance_amount)
        </p>

        {{-- PAYMENT RECEIPT --}}

        @if(!empty($booking->receipt_image))

            <div style="margin-top:15px;">

                <strong>Uploaded Receipt:</strong><br><br>

                <img
                    src="{{ asset('storage/' . $booking->receipt_image) }}"
                    alt="Receipt"
                    width="250"
                    style="
                        border:1px solid #ccc;
                        border-radius:8px;
                        padding:5px;
                    ">

            </div>

        @endif

        {{-- SPECIAL REQUESTS --}}

        @if($booking->special_requests)

            <p style="margin-top:15px;">
                <strong>Special Requests:</strong><br>

                {{ $booking->special_requests }}
            </p>

        @endif

        {{-- CANCEL BUTTON --}}

        @if($booking->status === 'pending')

            <form method="POST"
                  action="{{ route('customer.bookings.cancel', $booking) }}"
                  style="margin-top:20px;">

                @csrf
                @method('PATCH')

                <button type="submit"
                        class="btn danger"
                        onclick="return confirm('Are you sure you want to cancel this reservation?')">

                    Cancel Reservation

                </button>

            </form>

        @endif

    </div>

</div>

@endsection