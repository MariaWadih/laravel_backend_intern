<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\VehicleCategory;
use App\Models\Location;
use App\Models\InsurancePlan;
use App\Models\MaintenanceRecord;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AdminController extends Controller
{
    public function index()
    {
        $stats = Cache::remember('admin_dashboard_stats', 600, function () {
            return [
                'vehicles' => Vehicle::count(),
                'categories' => VehicleCategory::count(),
                'locations' => Location::count(),
                'insurance_plans' => InsurancePlan::count(),
                'maintenance' => MaintenanceRecord::where('status', '!=', 'completed')->count(),
                'reservations' => Reservation::count(),
                'active_rentals' => Reservation::where('status', 'confirmed')->count(),
                'total_revenue' => \App\Models\Payment::where('status', 'completed')->sum('amount'),
            ];
        });

        $recent_reservations = Reservation::with(['user', 'vehicle'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_reservations'));
    }
}
