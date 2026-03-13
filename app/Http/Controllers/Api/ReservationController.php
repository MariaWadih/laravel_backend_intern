<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Vehicle;
use App\Models\InsurancePlan;
use App\Models\MaintenanceRecord;
use App\Mail\ReservationConfirmedMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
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
        
        // Correct overlap check: existing pickup < requested return AND existing return > requested pickup
        // This covers all overlap cases including when an existing reservation fully contains the requested period.
        // Cancelled reservations are excluded as they no longer block availability.
        $conflicts = Reservation::where('vehicle_id', $vehicle->id)
            ->where('status', '!=', 'cancelled')
            ->where('pickup_date', '<', $validated['return_date'])
            ->where('return_date', '>', $validated['pickup_date'])
            ->exists();

        if ($conflicts) {
            return response()->json(['message' => 'Vehicle is not available for the selected dates.'], 422);
        }

        // Check if under maintenance
        $isUnderMaintenance = MaintenanceRecord::where('vehicle_id', $vehicle->id)
            ->where('status', '!=', 'completed')
            ->where('start_date', '<', $validated['return_date'])
            ->where('end_date', '>', $validated['pickup_date'])
            ->exists();

        if ($isUnderMaintenance) {
            return response()->json(['message' => 'Vehicle is under maintenance for the selected dates.'], 422);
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

    public function show(Request $request, Reservation $reservation)
    {
        if ($request->user()->role !== 'admin' && $reservation->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json($reservation->load(['user', 'vehicle', 'pickupLocation', 'returnLocation', 'insurancePlans']));
    }

    public function update(Request $request, Reservation $reservation)
    {
        // Only allow status changes if admin
        if ($request->user()->role === 'admin') {
            $validated = $request->validate([
                'status' => 'required|in:pending,confirmed,cancelled,ongoing,completed',
            ]);
            $oldStatus = $reservation->status;
            $reservation->update($validated);

            // Send confirmation email to customer when admin confirms via API
            if ($validated['status'] === 'confirmed' && $oldStatus !== 'confirmed') {
                Mail::to($reservation->user->email)
                    ->send(new ReservationConfirmedMail($reservation));
            }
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
