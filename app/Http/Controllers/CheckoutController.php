<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Reservation;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewReservationAdminMail;
use Carbon\Carbon;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartContent = $this->getCartContent();
        if (empty($cartContent)) {
            return redirect()->route('vehicles.index')->with('error', 'Your cart is empty.');
        }

        $totals = $this->calculateTotals($cartContent);

        return view('checkout.details', array_merge($totals, ['cart' => $cartContent]));
    }

    public function process(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'notes' => 'nullable|string',
            'receipt' => 'required|image|mimes:jpeg,png,jpg,pdf|max:2048',
        ]);

        $cartContent = $this->getCartContent();
        if (empty($cartContent)) {
            return redirect()->route('vehicles.index')->with('error', 'Your cart is empty.');
        }

        $totals = $this->calculateTotals($cartContent);

        try {
            DB::beginTransaction();

            $receiptPath = null;
            if ($request->hasFile('receipt')) {
                $receiptPath = $request->file('receipt')->store('receipts', 'public');
            }

            // In this simple implementation, we might create one reservation per cart item
            // or one reservation for the whole cart if it's designed that way.
            // Given the Reservation model has vehicle_id, it's 1-to-1 with vehicle.
            
            foreach ($cartContent as $item) {
                // Final availability check before creating reservation
                $isBooked = Reservation::where('vehicle_id', $item['vehicle_id'])
                    ->whereNotIn('status', ['cancelled'])
                    ->where(function($query) use ($item) {
                        $query->where('pickup_date', '<', $item['end_date'])
                              ->where('return_date', '>', $item['start_date']);
                    })
                    ->exists();

                if ($isBooked) {
                    throw new \Exception("The vehicle '{$item['name']}' has just been reserved by someone else for your dates. Please remove it from your selection.");
                }

                $reservation = Reservation::create([
                    'user_id' => Auth::id(),
                    'full_name' => $request->full_name,
                    'phone' => $request->phone,
                    'address' => $request->address,
                    'vehicle_id' => $item['vehicle_id'],
                    'pickup_location_id' => $item['location_id'],
                    'return_location_id' => $item['location_id'], // Default to same for now
                    'pickup_date' => $item['start_date'],
                    'return_date' => $item['end_date'],
                    'status' => 'pending',
                    'total_amount' => ($item['price'] + $item['insurance_price']) * $item['quantity'] * $item['days'],
                    'notes' => $request->notes,
                ]);

                if ($item['insurance_id']) {
                    $reservation->insurancePlans()->attach($item['insurance_id'], [
                        'price_applied' => $item['insurance_price']
                    ]);
                }

                // Create payment record for each reservation
                Payment::create([
                    'reservation_id' => $reservation->id,
                    'amount' => $reservation->total_amount,
                    'method' => 'receipt',
                    'status' => 'pending',
                    'receipt' => $receiptPath,
                    'paid_at' => now(),
                ]);

                // Notify admin
                Mail::to(config('mail.admin_email', env('ADMIN_EMAIL', 'admin@babiauto.com')))
                    ->send(new NewReservationAdminMail($reservation));
            }

            // Clear Cart
            CartItem::where('user_id', Auth::id())->delete();
            session()->forget('cart');

            DB::commit();

            return redirect()->route('dashboard')->with('success', 'Your reservation has been submitted successfully and is awaiting verification.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    private function getCartContent()
    {
        if (Auth::check()) {
            $dbItems = CartItem::with(['vehicle', 'location', 'insurancePlan'])
                ->where('user_id', Auth::id())
                ->get();
            
            $cart = [];
            foreach ($dbItems as $item) {
                $startDate = Carbon::parse($item->start_date);
                $endDate = Carbon::parse($item->end_date);
                $days = $startDate->diffInDays($endDate) ?: 1;

                $cartId = $item->vehicle_id . '_' . $item->start_date->format('Y-m-d') . '_' . $item->end_date->format('Y-m-d');
                $cart[$cartId] = [
                    "db_id" => $item->id,
                    "vehicle_id" => $item->vehicle_id,
                    "name" => $item->vehicle->make . " " . $item->vehicle->model,
                    "quantity" => $item->quantity,
                    "price" => $item->vehicle->daily_rate,
                    "image" => $item->vehicle->image_url 
                        ? (str_starts_with($item->vehicle->image_url, 'http') ? $item->vehicle->image_url : asset($item->vehicle->image_url))
                        : "https://images.unsplash.com/photo-1494976388531-d1058494cdd8?auto=format&fit=crop&q=80&w=2070",
                    "days" => $days,
                    "start_date" => $item->start_date->format('Y-m-d'),
                    "end_date" => $item->end_date->format('Y-m-d'),
                    "location_name" => $item->location->name,
                    "location_id" => $item->location_id,
                    "insurance_name" => $item->insurancePlan ? $item->insurancePlan->name : 'No Insurance',
                    "insurance_price" => $item->insurancePlan ? $item->insurancePlan->price_per_day : 0,
                    "insurance_id" => $item->insurance_plan_id,
                ];
            }
            return $cart;
        }

        return session()->get('cart', []);
    }

    private function calculateTotals($cart)
    {
        $subtotal = 0;
        $insurance_total = 0;
        
        foreach($cart as $id => $details) {
            $subtotal += $details['price'] * $details['quantity'] * $details['days'];
            if(isset($details['insurance_price'])) {
                $insurance_total += $details['insurance_price'] * $details['quantity'] * $details['days'];
            }
        }

        $total = $subtotal + $insurance_total;

        return compact('subtotal', 'insurance_total', 'total');
    }
}
