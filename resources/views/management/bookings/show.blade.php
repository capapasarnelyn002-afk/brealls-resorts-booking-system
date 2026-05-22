@extends('layouts.app')

@section('content')

<div class="section-title">

    <h1>
        Booking {{ $booking->booking_reference }}
    </h1>

    <a href="{{ route('management.bookings.index') }}"
       class="btn secondary">

        Back

    </a>

</div>

<div class="grid">

    <div class="card">

        <h3>Reservation Details</h3>

        <p>
            <strong>Guest:</strong>
            {{ $booking->guest_name }}
        </p>

        <p>
            <strong>Email:</strong>
            {{ $booking->guest_email }}
        </p>

        <p>
            <strong>Phone:</strong>
            {{ $booking->guest_phone }}
        </p>

        <p>
            <strong>Accommodation:</strong>
            {{ $booking->accommodation?->name }}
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

            <span class="badge {{ $booking->status }}">
                {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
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
            @peso($booking->balance)
        </p>

        <p>
            <strong>Requests:</strong>

            {{ $booking->special_requests ?: 'None' }}
        </p>

        {{-- RECEIPT IMAGE --}}

        @if(!empty($booking->receipt_image))

            <div style="margin-top:20px;">

                <strong>GCash Receipt:</strong>

                <br><br>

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

        {{-- ACTION BUTTONS --}}

        <div class="actions" style="margin-top:20px;">

            @if(in_array($booking->status, ['pending','approved']))

                <form method="POST"
                      action="{{ route('management.bookings.status', $booking) }}">

                    @csrf
                    @method('PATCH')

                    <input type="hidden"
                           name="status"
                           value="approved">

                    <button class="btn small success"
                            type="submit">

                        Approve

                    </button>

                </form>

                <form method="POST"
                      action="{{ route('management.bookings.status', $booking) }}">

                    @csrf
                    @method('PATCH')

                    <input type="hidden"
                           name="status"
                           value="rejected">

                    <button class="btn small danger"
                            type="submit">

                        Reject

                    </button>

                </form>

                <form method="POST"
                      action="{{ route('management.bookings.status', $booking) }}">

                    @csrf
                    @method('PATCH')

                    <input type="hidden"
                           name="status"
                           value="cancelled">

                    <button class="btn small warning"
                            type="submit">

                        Cancel

                    </button>

                </form>

            @endif

            @if($booking->status === 'approved')

                <form method="POST"
                      action="{{ route('management.bookings.check-in', $booking) }}">

                    @csrf
                    @method('PATCH')

                    <button class="btn small"
                            type="submit">

                        Check In

                    </button>

                </form>

            @endif

            @if($booking->status === 'checked_in')

                <form method="POST"
                      action="{{ route('management.bookings.check-out', $booking) }}">

                    @csrf
                    @method('PATCH')

                    <button class="btn small"
                            type="submit">

                        Check Out

                    </button>

                </form>

            @endif

        </div>

    </div>

</div>

@endsection