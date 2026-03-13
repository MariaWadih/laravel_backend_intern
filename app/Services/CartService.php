<?php

namespace App\Services;

use App\Models\CartItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class CartService
{
    /**
     * Get the current cart content from either DB (if authenticated) or session.
     *
     * @return array
     */
    public function getCartContent(): array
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
                    "image" => $item->vehicle->formatted_image_url,
                    "days" => $days,
                    "start_date" => $item->start_date->format('Y-m-d'),
                    "end_date" => $item->end_date->format('Y-m-d'),
                    "location_name" => $item->location->name,
                    "location_id" => $item->location_id,
                    "return_location_id" => $item->return_location_id ?? $item->location_id,
                    "insurance_name" => $item->insurancePlan ? $item->insurancePlan->name : 'No Insurance',
                    "insurance_price" => $item->insurancePlan ? $item->insurancePlan->price_per_day : 0,
                    "insurance_id" => $item->insurance_plan_id,
                ];
            }
            return $cart;
        }

        return session()->get('cart', []);
    }

    /**
     * Calculate subtotal, insurance, and total for the given cart items.
     *
     * @param array $cart
     * @return array
     */
    public function calculateTotals(array $cart): array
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

        return [
            'subtotal' => $subtotal,
            'insurance_total' => $insurance_total,
            'total' => $total
        ];
    }

    /**
     * Synchronize items from the session cart to the database cart for the authenticated user.
     *
     * @return void
     */
    public function syncSessionCartToDb(): void
    {
        $sessionCart = session()->get('cart', []);
        if (empty($sessionCart)) return;

        foreach ($sessionCart as $details) {
            $exists = CartItem::where('user_id', Auth::id())
                ->where('vehicle_id', $details['vehicle_id'])
                ->where('start_date', $details['start_date'])
                ->where('end_date', $details['end_date'])
                ->first();

            if ($exists) {
                $exists->increment('quantity', $details['quantity']);
            } else {
                CartItem::create([
                    'user_id' => Auth::id(),
                    'vehicle_id' => $details['vehicle_id'],
                    'location_id' => $details['location_id'],
                    'return_location_id' => $details['return_location_id'] ?? $details['location_id'],
                    'insurance_plan_id' => $details['insurance_id'],
                    'start_date' => $details['start_date'],
                    'end_date' => $details['end_date'],
                    'quantity' => $details['quantity'],
                ]);
            }
        }

        session()->forget('cart');
    }
}
