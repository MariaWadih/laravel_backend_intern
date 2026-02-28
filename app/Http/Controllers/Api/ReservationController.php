<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Vehicle;
use App\Models\InsurancePlan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $query = Reservation::query()->with(['user', 'vehicle', 'pickupLocation', 'returnLocation']);

        if ($request->user()->role !== 'admin') {
            $query->where('user_id', $request->user()->id);
        }

        return response()->json($query->paginate(10));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'pickup_location_id' => 'required|exists:locations,id',
            'return_location_id' => 'required|exists:locations,id',
            'pickup_date' => 'required|date|after_or_equal:today',
            'return_date' => 'required|date|after:pickup_date',
            'insurance_plan_ids' => 'nullable|array',
            'insurance_plan_ids.*' => 'exists:insurance_plans,id',
            'notes' => 'nullable|string',
        ]);

        $vehicle = Vehicle::findOrFail($validated['vehicle_id']);
        
        // Basic availability check
        $conflicts = Reservation::where('vehicle_id', $vehicle->id)
            ->where(function ($query) use ($validated) {
                $query->whereBetween('pickup_date', [$validated['pickup_date'], $validated['return_date']])
                    ->orWhereBetween('return_date', [$validated['pickup_date'], $validated['return_date']]);
            })->exists();

        if ($conflicts) {
            return response()->json(['message' => 'Vehicle is not available for the selected dates.'], 422);
        }

        $pickupDate = Carbon::parse($validated['pickup_date']);
        $returnDate = Carbon::parse($validated['return_date']);
        $days = $pickupDate->diffInDays($returnDate) ?: 1;

        $totalAmount = $days * $vehicle->daily_rate;

        $reservation = Reservation::create([
            'user_id' => $request->user()->id,
            'vehicle_id' => $validated['vehicle_id'],
            'pickup_location_id' => $validated['pickup_location_id'],
            'return_location_id' => $validated['return_location_id'],
            'pickup_date' => $validated['pickup_date'],
            'return_date' => $validated['return_date'],
            'status' => 'pending',
            'total_amount' => $totalAmount,
            'notes' => $validated['notes'] ?? null,
        ]);

        if (!empty($validated['insurance_plan_ids'])) {
            foreach ($validated['insurance_plan_ids'] as $planId) {
                $plan = InsurancePlan::find($planId);
                $reservation->insurancePlans()->attach($planId, [
                    'price_applied' => $plan->price_per_day * $days
                ]);
                $reservation->total_amount += $plan->price_per_day * $days;
            }
            $reservation->save();
        }

        return response()->json($reservation->load('insurancePlans'), 201);
    }

    public function show(Reservation $reservation)
    {
        return response()->json($reservation->load(['user', 'vehicle', 'pickupLocation', 'returnLocation', 'insurancePlans']));
    }

    public function update(Request $request, Reservation $reservation)
    {
        // Only allow status changes if admin
        if ($request->user()->role === 'admin') {
            $validated = $request->validate([
                'status' => 'required|in:pending,confirmed,cancelled,ongoing,completed',
            ]);
            $reservation->update($validated);
        } else {
            // Customers can only cancel their own pending/confirmed reservations
            if ($reservation->user_id !== $request->user()->id) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }

            $validated = $request->validate([
                'status' => 'required|in:cancelled',
            ]);

            if (!in_array($reservation->status, ['pending', 'confirmed'])) {
                return response()->json(['message' => 'Cannot cancel at this stage'], 422);
            }

            $reservation->update($validated);
        }

        return response()->json($reservation);
    }
}
