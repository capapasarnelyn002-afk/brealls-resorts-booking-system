@extends('layouts.app')

@section('content')
<div class="section-title">
    <h1>Booking Management</h1>
    <form method="GET" class="actions">
        <select name="status">
            <option value="">All Statuses</option>
            @foreach(['pending','approved','checked_in','checked_out','cancelled','rejected'] as $s)
                <option value="{{ $s }}" @selected($status === $s)>{{ ucwords(str_replace('_', ' ', $s)) }}</option>
            @endforeach
        </select>
        <button class="btn secondary" type="submit">Filter</button>
    </form>
</div>
<div class="card">
    <table>
        <thead><tr><th>Reference</th><th>Customer</th><th>Accommodation</th><th>Dates</th><th>Status</th><th>Payment</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse($bookings as $booking)
            <tr>
                <td>{{ $booking->booking_reference }}</td>
                <td>{{ $booking->guest_name }}<br><span class="muted">{{ $booking->guest_phone }}</span></td>
                <td>{{ $booking->accommodation?->name }}</td>
                <td>{{ $booking->check_in_date?->format('M d, Y') }} - {{ $booking->check_out_date?->format('M d, Y') }}</td>
                <td><span class="badge {{ $booking->status }}">{{ str_replace('_', ' ', $booking->status) }}</span></td>
                <td><span class="badge {{ $booking->payment_status }}">{{ $booking->payment_status }}</span><br>@peso($booking->paid_amount) / @peso($booking->total_amount)</td>
                <td><a class="btn small" href="{{ route('management.bookings.show', $booking) }}">Open</a></td>
            </tr>
        @empty
            <tr><td colspan="7">No booking records found.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="pagination">{{ $bookings->links() }}</div>
</div>
@endsection
