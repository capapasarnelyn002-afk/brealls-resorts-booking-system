@extends('layouts.app')

@section('content')

<div class="card">

    <h1>Submit Reservation</h1>

    <p class="muted">
        Select an accommodation and enter your preferred booking dates.
        The system will check availability before saving your reservation.
    </p>

    @include('components.form-errors')

    <form method="POST"
          action="{{ route('customer.bookings.store') }}"
          enctype="multipart/form-data">

        @csrf

        <div class="form-grid">

            <div>
                <label>Accommodation</label>

                <select name="accommodation_id" required>
                    <option value="">Select accommodation</option>

                    @foreach($accommodations as $item)

                        <option value="{{ $item->id }}">

                            {{ $item->code }} -
                            {{ $item->name }}
                            ({{ ucfirst($item->type) }},
                            ₱{{ number_format($item->price_per_night, 2) }},
                            Capacity {{ $item->capacity }})

                        </option>

                    @endforeach
                </select>
            </div>

            <div>
                <label>Guest Name</label>

                <input
                    name="guest_name"
                    value="{{ old('guest_name', auth()->user()->name) }}"
                    required>
            </div>

            <div>
                <label>Guest Email</label>

                <input
                    type="email"
                    name="guest_email"
                    value="{{ old('guest_email', auth()->user()->email) }}"
                    required>
            </div>

            <div>
                <label>Guest Phone</label>

                <input
                    name="guest_phone"
                    value="{{ old('guest_phone', auth()->user()->phone) }}"
                    required>
            </div>

            {{-- CHECK IN DATE --}}

            <div>
                <label>Check-in Date</label>

                <input
                    type="date"
                    id="check_in_date"
                    name="check_in_date"
                    value="{{ old('check_in_date') }}"
                    min="{{ date('Y-m-d') }}"
                    required>
            </div>

            {{-- CHECK OUT DATE --}}

            <div>
                <label>Check-out Date</label>

                <input
                    type="date"
                    id="check_out_date"
                    name="check_out_date"
                    value="{{ old('check_out_date') }}"
                    min="{{ date('Y-m-d') }}"
                    required>
            </div>

            <div>
                <label>Number of Guests</label>

                <input
                    type="number"
                    min="1"
                    name="number_of_guests"
                    value="{{ old('number_of_guests', 1) }}"
                    required>
            </div>

        </div>

        {{-- MODE OF PAYMENT --}}

        <div style="margin-top:15px;">

            <label>Mode of Payment</label>

            <select
                name="payment_method"
                id="payment_method"
                onchange="toggleGCash()"
                required>

                <option value="cash">Cash</option>
                <option value="gcash">GCash</option>

            </select>

        </div>

        {{-- GCASH DETAILS --}}

        <div id="gcash-details"
             style="display:none; margin-top:20px; border:1px solid #ddd; padding:15px; border-radius:8px;">

            <h3>GCash Payment Details</h3>

            <p>
                <strong>GCash Name:</strong>
                Arnelyn Capapas
            </p>

            <p>
                <strong>GCash Number:</strong>
                09073629280
            </p>

            <p>
                <strong>GCash QR Code:</strong>
            </p>

            <img
                src="{{ asset('images/gcash-qr.jpg') }}"
                alt="GCash QR Code"
                width="180"
                style="border:1px solid #ccc; padding:5px;">

            {{-- UPLOAD RECEIPT --}}

            <div style="margin-top:20px;">

                <label>Upload GCash Receipt / Reference Screenshot</label>

                <input
                    type="file"
                    name="receipt_image"
                    accept="image/*">

            </div>

            <p style="margin-top:10px; color:green; font-size:14px;">
                After uploading your GCash receipt,
                your payment status will automatically become:
                <strong>Paid via GCash</strong>
            </p>

        </div>

        {{-- SPECIAL REQUESTS --}}

        <div style="margin-top:14px;">

            <label>Special Requests</label>

            <textarea name="special_requests">{{ old('special_requests') }}</textarea>

        </div>

        {{-- BUTTONS --}}

        <div style="margin-top:16px;">

            <button class="btn" type="submit">
                Submit Reservation
            </button>

            <a class="btn secondary" href="{{ route('home') }}">
                Cancel
            </a>

        </div>

    </form>

</div>

{{-- JAVASCRIPT --}}

<script>

    // TOGGLE GCASH DETAILS

    function toggleGCash()
    {
        let paymentMethod =
            document.getElementById('payment_method').value;

        let gcashDetails =
            document.getElementById('gcash-details');

        if (paymentMethod === 'gcash') {

            gcashDetails.style.display = 'block';

        } else {

            gcashDetails.style.display = 'none';
        }
    }

    // CHECK-IN / CHECK-OUT VALIDATION

    const checkInInput =
        document.getElementById('check_in_date');

    const checkOutInput =
        document.getElementById('check_out_date');

    checkInInput.addEventListener('change', function () {

        // Check-out cannot be below check-in
        checkOutInput.min = this.value;

        // Reset invalid checkout date
        if (checkOutInput.value < this.value) {

            checkOutInput.value = '';
        }
    });

</script>

@endsection