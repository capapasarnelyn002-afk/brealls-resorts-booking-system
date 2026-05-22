@extends('layouts.app')

@section('content')
<div class="section-title">
    <h1>Payment Transactions</h1>
</div>
<div class="card">
    <table>
        <thead><tr><th>Reference</th><th>Booking</th><th>Customer</th><th>Amount</th><th>Method</th><th>Date</th><th>Status</th><th>Recorded By</th></tr></thead>
        <tbody>
        @forelse($payments as $payment)
            <tr>
                <td>{{ $payment->payment_reference }}</td>
                <td><a href="{{ route('management.bookings.show', $payment->booking) }}">{{ $payment->booking?->booking_reference }}</a></td>
                <td>{{ $payment->booking?->customer?->name }}</td>
                <td>@peso($payment->amount)</td>
                <td>{{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}</td>
                <td>{{ $payment->payment_date?->format('M d, Y') }}</td>
                <td><span class="badge {{ $payment->status }}">{{ $payment->status }}</span></td>
                <td>{{ $payment->recorder?->name }}</td>
            </tr>
        @empty
            <tr><td colspan="8">No payments recorded yet.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="pagination">{{ $payments->links() }}</div>
</div>
@endsection
