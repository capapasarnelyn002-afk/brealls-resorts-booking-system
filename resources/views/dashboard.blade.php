@extends('layouts.app')

@section('content')
<div class="section-title">
    <div>
        <h1>Dashboard</h1>
        <p class="muted">Welcome, {{ auth()->user()->name }}. Role: {{ ucfirst(auth()->user()->role) }}</p>
    </div>
</div>

<div class="grid">
    @foreach($stats as $label => $value)
        <div class="card">
            <div class="muted">{{ ucwords(str_replace('_', ' ', $label)) }}</div>
            <div class="stat">{{ is_numeric($value) && str_contains($label, 'revenue') ? '₱'.number_format($value, 2) : $value }}</div>
        </div>
    @endforeach
</div>

<div class="card" style="margin-top:18px;">
    <div class="section-title">
        <h2>{{ auth()->user()->isCustomer() ? 'Recent Reservations' : 'Latest Bookings' }}</h2>
        @if(auth()->user()->isCustomer())
            <a href="{{ route('customer.bookings.create') }}" class="btn">New Reservation</a>
        @else
            <a href="{{ route('management.bookings.index') }}" class="btn">Manage Bookings</a>
        @endif
    </div>
    <table>
        <thead>
        <tr>
            <th>Reference</th>
            <th>Accommodation</th>
            <th>Dates</th>
            <th>Status</th>
            <th>Total</th>
        </tr>
        </thead>
        <tbody>
        @forelse($bookings as $booking)
            <tr>
                <td>{{ $booking->booking_reference }}</td>
                <td>{{ $booking->accommodation?->name }}</td>
                <td>{{ $booking->check_in_date?->format('M d, Y') }} - {{ $booking->check_out_date?->format('M d, Y') }}</td>
                <td><span class="badge {{ $booking->status }}">{{ str_replace('_', ' ', $booking->status) }}</span></td>
                <td>@peso($booking->total_amount)</td>
            </tr>
        @empty
            <tr><td colspan="5">No booking records yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
