<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $accommodations = Accommodation::query()
            ->where('status', 'available')
            ->orderBy('type')
            ->orderBy('price_per_night')
            ->take(8)
            ->get();

        return view('home', compact('accommodations'));
    }
}
