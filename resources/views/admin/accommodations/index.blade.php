@extends('layouts.app')

@section('content')

<div class="card">

    <div style="
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:20px;
        flex-wrap:wrap;
        gap:10px;
    ">

        <h1>Booking Management</h1>

        <form method="GET"
              action="{{ route('management.bookings.index') }}"
              style="display:flex; gap:10px; align-items:center;">

            <select name="status">

                <option value="">All Statuses</option>

                <option value="pending"
                    {{ request('status') == 'pending' ? 'selected' : '' }}>
                    Pending
                </option>

                <option value="approved"
                    {{ request('status') == 'approved' ? 'selected' : '' }}>
                    Approved
                </option>

                <option value="cancelled"
                    {{ request('status') == 'cancelled' ? 'selected' : '' }}>
                    Cancelled
                </option>

                <option value="completed"
                    {{ request('status') == 'completed' ? 'selected' : '' }}>
                    Completed
                </option>

            </select>

            <button type="submit" class="btn">

                Filter

            </button>

        </form>

    </div>

    @if($bookings->count())

        <div style="overflow-x:auto;">

            <table class="table">

                <thead>

                    <tr>

                        <th>REFERENCE</th>
                        <th>CUSTOMER</th>
                        <th>ACCOMMODATION</th>
                        <th>DATES</th>
                        <th>STATUS</th>
                        <th>PAYMENT</th>
                        <th>ACTIONS</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($bookings as $booking)

                        <tr>

                            <!-- REFERENCE -->
                            <td>

                                {{ $booking->reference_number }}

                            </td>

                            <!-- CUSTOMER -->
                            <td>

                                <strong>

                                    {{ $booking->guest_name }}

                                </strong>

                                <br>

                                {{ $booking->guest_phone }}

                            </td>

                            <!-- ACCOMMODATION -->
                            <td>

                                {{ $booking->accommodation->name }}

                            </td>

                            <!-- DATES -->
                            <td>

                                {{ $booking->check_in_date->format('M d, Y') }}

                                -

                                {{ $booking->check_out_date->format('M d, Y') }}

                            </td>

                            <!-- STATUS -->
                            <td>

                                <span class="badge">

                                    {{ ucfirst($booking->status) }}

                                </span>

                            </td>

                            <!-- PAYMENT -->
                            <td>

                                <!-- PAYMENT METHOD -->
                                <div style="margin-bottom:6px;">

                                    <span class="badge secondary">

                                        {{ ucfirst($booking->payment_method ?? 'Cash') }}

                                    </span>

                                </div>

                                <!-- PAYMENT STATUS -->
                                <div style="margin-bottom:6px;">

                                    <span class="badge">

                                        {{ ucfirst($booking->payment_status) }}

                                    </span>

                                </div>

                                <!-- PAYMENT AMOUNT -->
                                <div>

                                    @peso($booking->paid_amount)
                                    /
                                    @peso($booking->total_amount)

                                </div>

                            </td>

                            <!-- ACTIONS -->
                            <td>

                                <a href="{{ route('management.bookings.show', $booking) }}"
                                   class="btn">

                                    Open

                                </a>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <div style="margin-top:20px;">

            {{ $bookings->links() }}

        </div>

    @else

        <div class="empty-state">

            <h3>No bookings found</h3>

            <p>
                There are no reservations available right now.
            </p>

        </div>

    @endif

</div>

@endsection