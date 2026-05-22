<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->isCustomer()) {
            $bookings = Booking::with('accommodation')
                ->where('user_id', $user->id)
                ->latest()
                ->take(5)
                ->get();

            $stats = [
                'my_bookings' => Booking::where('user_id', $user->id)->count(),
                'pending' => Booking::where('user_id', $user->id)->where('status', 'pending')->count(),
                'approved' => Booking::where('user_id', $user->id)->where('status', 'approved')->count(),
            ];

            return view('dashboard', compact('stats', 'bookings'));
        }

        $stats = [
            'users' => User::count(),
            'customers' => User::where('role', 'customer')->count(),
            'accommodations' => Accommodation::count(),
            'available_accommodations' => Accommodation::where('status', 'available')->count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'approved_bookings' => Booking::where('status', 'approved')->count(),
            'checked_in' => Booking::where('status', 'checked_in')->count(),
            'revenue' => Payment::where('status', 'paid')->sum('amount'),
        ];

        $bookings = Booking::with(['customer', 'accommodation'])
            ->latest()
            ->take(8)
            ->get();

        return view('dashboard', compact('stats', 'bookings'));
    }
}
