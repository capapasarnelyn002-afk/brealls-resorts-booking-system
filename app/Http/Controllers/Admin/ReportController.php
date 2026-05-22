<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->validatedFilters($request);
        $summary = $this->buildSummary($filters);
        $savedReports = Report::with('generator')->latest()->take(8)->get();

        return view('admin.reports.index', compact('filters', 'summary', 'savedReports'));
    }

    public function store(Request $request): RedirectResponse
    {
        $filters = $this->validatedFilters($request);
        $summary = $this->buildSummary($filters);

        Report::create([
            'generated_by' => $request->user()->id,
            'type' => $filters['type'],
            'date_from' => $filters['date_from'] ?? null,
            'date_to' => $filters['date_to'] ?? null,
            'summary' => $summary,
        ]);

        return back()->with('success', 'Report snapshot saved successfully.');
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $this->validatedFilters($request);
        $type = $filters['type'];
        $fileName = 'brealls-' . $type . '-report-' . now()->format('Ymd-His') . '.csv';

        return Response::streamDownload(function () use ($filters) {
            $handle = fopen('php://output', 'w');
            $type = $filters['type'];

            if ($type === 'bookings') {
                fputcsv($handle, ['Reference', 'Customer', 'Accommodation', 'Check In', 'Check Out', 'Status', 'Total']);
                $this->bookingQuery($filters)->with(['customer', 'accommodation'])->each(function ($booking) use ($handle) {
                    fputcsv($handle, [
                        $booking->booking_reference,
                        $booking->customer?->name,
                        $booking->accommodation?->name,
                        $booking->check_in_date?->format('Y-m-d'),
                        $booking->check_out_date?->format('Y-m-d'),
                        $booking->status,
                        $booking->total_amount,
                    ]);
                });
            } elseif ($type === 'payments') {
                fputcsv($handle, ['Reference', 'Booking', 'Amount', 'Method', 'Date', 'Status', 'Recorded By']);
                $this->paymentQuery($filters)->with(['booking', 'recorder'])->each(function ($payment) use ($handle) {
                    fputcsv($handle, [
                        $payment->payment_reference,
                        $payment->booking?->booking_reference,
                        $payment->amount,
                        $payment->payment_method,
                        $payment->payment_date?->format('Y-m-d'),
                        $payment->status,
                        $payment->recorder?->name,
                    ]);
                });
            } else {
                fputcsv($handle, ['Accommodation', 'Type', 'Capacity', 'Total Bookings', 'Revenue']);
                Accommodation::withCount('bookings')
                    ->withSum('bookings', 'total_amount')
                    ->orderBy('type')
                    ->each(function ($accommodation) use ($handle) {
                        fputcsv($handle, [
                            $accommodation->name,
                            $accommodation->type,
                            $accommodation->capacity,
                            $accommodation->bookings_count,
                            $accommodation->bookings_sum_total_amount ?? 0,
                        ]);
                    });
            }

            fclose($handle);
        }, $fileName, ['Content-Type' => 'text/csv']);
    }

    private function validatedFilters(Request $request): array
    {
        return $request->validate([
            'type' => ['nullable', Rule::in(['bookings', 'payments', 'usage'])],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]) + ['type' => 'bookings'];
    }

    private function buildSummary(array $filters): array
    {
        if ($filters['type'] === 'payments') {
            $query = $this->paymentQuery($filters);

            return [
                'total_records' => (clone $query)->count(),
                'total_amount' => (clone $query)->sum('amount'),
                'paid_count' => (clone $query)->where('status', 'paid')->count(),
                'partial_count' => (clone $query)->where('status', 'partial')->count(),
            ];
        }

        if ($filters['type'] === 'usage') {
            return [
                'total_accommodations' => Accommodation::count(),
                'available' => Accommodation::where('status', 'available')->count(),
                'rooms' => Accommodation::where('type', 'room')->count(),
                'cottages' => Accommodation::where('type', 'cottage')->count(),
                'total_booking_revenue' => Booking::sum('total_amount'),
            ];
        }

        $query = $this->bookingQuery($filters);

        return [
            'total_records' => (clone $query)->count(),
            'pending' => (clone $query)->where('status', 'pending')->count(),
            'approved' => (clone $query)->where('status', 'approved')->count(),
            'checked_in' => (clone $query)->where('status', 'checked_in')->count(),
            'checked_out' => (clone $query)->where('status', 'checked_out')->count(),
            'total_amount' => (clone $query)->sum('total_amount'),
        ];
    }

    private function bookingQuery(array $filters)
    {
        return Booking::query()
            ->when($filters['date_from'] ?? null, fn ($query, $date) => $query->whereDate('created_at', '>=', $date))
            ->when($filters['date_to'] ?? null, fn ($query, $date) => $query->whereDate('created_at', '<=', $date));
    }

    private function paymentQuery(array $filters)
    {
        return Payment::query()
            ->when($filters['date_from'] ?? null, fn ($query, $date) => $query->whereDate('payment_date', '>=', $date))
            ->when($filters['date_to'] ?? null, fn ($query, $date) => $query->whereDate('payment_date', '<=', $date));
    }
}
