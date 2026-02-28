<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::query();

        if ($request->user()->role !== 'admin') {
            $query->whereHas('reservation', function($q) use ($request) {
                $q->where('user_id', $request->user()->id);
            });
        }

        return response()->json($query->with('reservation')->paginate(10));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'amount' => 'required|numeric|min:0',
            'method' => 'required|string',
            'transaction_ref' => 'required|string|unique:payments',
        ]);

        $reservation = Reservation::findOrFail($validated['reservation_id']);

        // Check ownership if not admin
        if ($request->user()->role !== 'admin' && $reservation->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $payment = Payment::create([
            'reservation_id' => $validated['reservation_id'],
            'amount' => $validated['amount'],
            'method' => $validated['method'],
            'status' => 'completed', // Assuming successful payment for now
            'transaction_ref' => $validated['transaction_ref'],
            'paid_at' => now(),
        ]);

        // Update reservation status to confirmed
        if ($reservation->status === 'pending') {
            $reservation->update(['status' => 'confirmed']);
        }
        
        return response()->json($payment, 201);
    }

    public function show(Payment $payment, Request $request)
    {
        // Ownership check
        if ($request->user()->role !== 'admin' && $payment->reservation->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json($payment->load('reservation'));
    }
}
