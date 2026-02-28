<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('reservation.user')->latest()->paginate(10);
        return view('admin.payments.index', compact('payments'));
    }

    public function show(Payment $payment)
    {
        return view('admin.payments.show', compact('payment'));
    }

    public function updateStatus(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,completed,failed,refunded',
        ]);

        $payment->update([
            'status' => $validated['status'],
        ]);

        // If payment is completed, also mark reservation as confirmed if it was pending
        if ($validated['status'] === 'completed' && $payment->reservation->status === 'pending') {
            $payment->reservation->update(['status' => 'confirmed']);
        }

        return back()->with('success', 'Payment status updated successfully.');
    }
}
