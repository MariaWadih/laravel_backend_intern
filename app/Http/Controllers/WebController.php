<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\VehicleCategory;
use App\Models\Reservation;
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
        $query = Vehicle::query()->with('category')->where('status', 'available');

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('make', 'like', '%' . $request->search . '%')
                  ->orWhere('model', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Location filtering could be added here if vehicles were tied to locations.
        // For now, we'll just keep it as a UI filter that might be used for reservations.

        $vehicles = $query->paginate(12)->withQueryString();
        $categories = VehicleCategory::all();

        return view('vehicles.index', compact('vehicles', 'categories'));
    }

    public function showVehicle(Vehicle $vehicle)
    {
        return view('vehicles.show', compact('vehicle'));
    }

    public function storeReservation(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'pickup_location_id' => 'required|exists:locations,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'insurance_plan_id' => 'nullable|exists:insurance_plans,id',
        ]);

        $startDate = Carbon::parse($validated['start_date']);
        $endDate = Carbon::parse($validated['end_date']);
        $days = $startDate->diffInDays($endDate);
        if ($days == 0) $days = 1;

        $totalAmount = $vehicle->daily_rate * $days;

        // Create reservation
        $reservation = Reservation::create([
            'user_id' => auth()->id(),
            'vehicle_id' => $vehicle->id,
            'pickup_location_id' => $validated['pickup_location_id'],
            'return_location_id' => $validated['pickup_location_id'], // Default to same for now
            'pickup_date' => $validated['start_date'],
            'return_date' => $validated['end_date'],
            'total_amount' => $totalAmount,
            'status' => 'pending',
        ]);

        if (isset($validated['insurance_plan_id'])) {
            $reservation->insurancePlans()->attach($validated['insurance_plan_id']);
            $plan = \App\Models\InsurancePlan::find($validated['insurance_plan_id']);
            $reservation->increment('total_amount', $plan->price_per_day * $days);
        }

        // Notify admin
        Mail::to(config('mail.admin_email', env('ADMIN_EMAIL', 'admin@babiauto.com')))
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

        Mail::to(config('mail.admin_email', env('ADMIN_EMAIL', 'admin@babiauto.com')))
            ->send(new ContactInquiryMail($validated));

        return back()->with('success', 'Your inquiry has been sent successfully. We will get back to you soon!');
    }
}
