@extends('layouts.app')

@section('content')
<div class="section-title">
    <h1>My Reservations</h1>
    <a href="{{ route('customer.bookings.create') }}" class="btn">New Reservation</a>
</div>
<div class="card">
    <table>
        <thead><tr><th>Reference</th><th>Accommodation</th><th>Dates</th><th>Status</th><th>Payment</th><th>Total</th><th>Action</th></tr></thead>
        <tbody>
        @forelse($bookings as $booking)
            <tr>
                <td>{{ $booking->booking_reference }}</td>
                <td>{{ $booking->accommodation?->name }}</td>
                <td>{{ $booking->check_in_date?->format('M d, Y') }} - {{ $booking->check_out_date?->format('M d, Y') }}</td>
                <td><span class="badge {{ $booking->status }}">{{ str_replace('_', ' ', $booking->status) }}</span></td>
                <td><span class="badge {{ $booking->payment_status }}">{{ $booking->payment_status }}</span></td>
                <td>@peso($booking->total_amount)</td>
                <td><a href="{{ route('customer.bookings.show', $booking) }}" class="btn small">View</a></td>
            </tr>
        @empty
            <tr><td colspan="7">No reservations yet.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="pagination">{{ $bookings->links() }}</div>
</div>
@endsection
