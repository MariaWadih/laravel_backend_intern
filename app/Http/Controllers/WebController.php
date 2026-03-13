<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\VehicleCategory;
use App\Models\Reservation;
use App\Models\MaintenanceRecord;
use App\Mail\NewReservationAdminMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactInquiryMail;
use Carbon\Carbon;

class WebController extends Controller
{
    public function index()
    {
        $featuredVehicles = Vehicle::with('category')
            ->where('status', 'available')
            ->latest()
            ->take(6)
            ->get();

        $categories = VehicleCategory::all();

        return view('home', compact('featuredVehicles', 'categories'));
    }

    public function vehicles(Request $request)
    {
        $query = Vehicle::query()->with(['category', 'location'])->where('status', 'available');

        // Search by name (make or model)
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('make', 'like', '%' . $request->search . '%')
                  ->orWhere('model', 'like', '%' . $request->search . '%');
            });
        }

        // Search by location
        if ($request->filled('location')) {
            $query->where('location_id', $request->location);
        }

        // Filter by Pick-up Date (availability)
        if ($request->filled('start_date')) {
            $date = $request->start_date;
            // Exclude if has active reservation
            $query->whereDoesntHave('reservations', function($q) use ($date) {
                $q->where('status', '!=', 'cancelled')
                  ->where(function($sq) use ($date) {
                      $sq->whereDate('pickup_date', '<=', $date)
                         ->whereDate('return_date', '>=', $date);
                  });
            });

            // Exclude if has active maintenance
            $query->whereDoesntHave('maintenanceRecords', function($q) use ($date) {
                $q->where('status', '!=', 'completed')
                  ->where(function($sq) use ($date) {
                      $sq->whereDate('start_date', '<=', $date)
                         ->whereDate('end_date', '>=', $date);
                  });
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $vehicles = $query->paginate(12)->withQueryString();
        $categories = VehicleCategory::all();
        $locations = \App\Models\Location::all();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('vehicles.partials.vehicle-grid', compact('vehicles'))->render(),
                'count' => $vehicles->total()
            ]);
        }

        return view('vehicles.index', compact('vehicles', 'categories', 'locations'));
    }

    public function showVehicle(Vehicle $vehicle)
    {
        return view('vehicles.show', compact('vehicle'));
    }

    public function storeReservation(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'pickup_location_id' => 'required|exists:locations,id',
            'return_location_id' => 'nullable|exists:locations,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'insurance_plan_id' => 'nullable|exists:insurance_plans,id',
        ]);

        $startDateStr = $validated['start_date'];
        $endDateStr = $validated['end_date'];

        $startDate = Carbon::parse($startDateStr);
        $endDate = Carbon::parse($endDateStr);

        // Check if already reserved
        $isReserved = Reservation::where('vehicle_id', $vehicle->id)
            ->where('status', '!=', 'cancelled')
            ->where('pickup_date', '<', $endDateStr)
            ->where('return_date', '>', $startDateStr)
            ->exists();

        if ($isReserved) {
            return back()->withErrors(['start_date' => 'The vehicle is already reserved for these dates.'])->withInput();
        }

        // Check if under maintenance
        $isUnderMaintenance = MaintenanceRecord::where('vehicle_id', $vehicle->id)
            ->where('status', '!=', 'completed')
            ->where('start_date', '<', $endDateStr)
            ->where('end_date', '>', $startDateStr)
            ->exists();

        if ($isUnderMaintenance) {
            return back()->withErrors(['start_date' => 'The vehicle is under maintenance during the selected dates.'])->withInput();
        }

        $days = $startDate->diffInDays($endDate);
        if ($days == 0) $days = 1;

        $totalAmount = $vehicle->daily_rate * $days;

        // Create reservation
        $reservation = Reservation::create([
            'user_id' => auth()->id(),
            'vehicle_id' => $vehicle->id,
            'pickup_location_id' => $validated['pickup_location_id'],
            'return_location_id' => $validated['return_location_id'] ?? $validated['pickup_location_id'],
            'pickup_date' => $validated['start_date'],
            'return_date' => $validated['end_date'],
            'total_amount' => $totalAmount,
            'status' => 'pending',
        ]);

        if (isset($validated['insurance_plan_id'])) {
            $plan = \App\Models\InsurancePlan::find($validated['insurance_plan_id']);
            $priceApplied = $plan->price_per_day * $days;
            $reservation->insurancePlans()->attach($validated['insurance_plan_id'], [
                'price_applied' => $priceApplied
            ]);
            $reservation->increment('total_amount', $priceApplied);
        }

        // Notify admin
        Mail::to(config('mail.admin_email'))
            ->send(new NewReservationAdminMail($reservation));

        return redirect()->route('dashboard')->with('success', 'Reservation created successfully!');
    }

    public function contact()
    {
        return view('contact');
    }

    public function sendContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        Mail::to(config('mail.admin_email'))
            ->send(new ContactInquiryMail($validated));

        return back()->with('success', 'Your inquiry has been sent successfully. We will get back to you soon!');
    }
}
