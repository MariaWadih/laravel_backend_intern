<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;

class DashboardController extends Controller
{
    public function index()
    {
        $reservations = auth()->user()->reservations()->with('vehicle', 'pickupLocation')->latest()->get();
        return view('dashboard', compact('reservations'));
    }
}
