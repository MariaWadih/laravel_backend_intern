<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\InsurancePlan;
use App\Models\Location;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Services\CartService;

class CartController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index()
    {
        $cart = $this->cartService->getCartContent();
        $totals = $this->cartService->calculateTotals($cart);

        return view('checkout.index', array_merge($totals, ['cart' => $cart]));
    }


    public function add(Request $request, Vehicle $vehicle)
    {
        $request->validate([
            'pickup_location_id' => 'required|exists:locations,id',
            'return_location_id' => 'nullable|exists:locations,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'insurance_plan_id' => 'nullable|exists:insurance_plans,id',
        ]);

        $startDate = $request->start_date;
        $endDate = $request->end_date;

        // Check for overlapping reservations
        $overlappingReservation = \App\Models\Reservation::where('vehicle_id', $vehicle->id)
            ->whereNotIn('status', ['cancelled'])
            ->where('pickup_date', '<', $endDate)
            ->where('return_date', '>', $startDate)
            ->exists();

        if ($overlappingReservation) {
            return back()->with('error', 'Sorry, this vehicle is already reserved for the selected dates.');
        }

        if (Auth::check()) {
            // Check if user already has an overlapping item in their cart (optional but good practice)
            $overlappingCartItem = CartItem::where('user_id', Auth::id())
                ->where('vehicle_id', $vehicle->id)
                ->where('start_date', '<', $endDate)
                ->where('end_date', '>', $startDate)
                ->exists();

            if ($overlappingCartItem) {
                return back()->with('error', 'You already have this vehicle in your selection for overlapping dates.');
            }

            CartItem::create([
                'user_id' => Auth::id(),
                'vehicle_id' => $vehicle->id,
                'location_id' => $request->pickup_location_id,
                'return_location_id' => $request->return_location_id ?? $request->pickup_location_id,
                'insurance_plan_id' => $request->insurance_plan_id,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'quantity' => 1,
            ]);
        } else {
            $cart = session()->get('cart', []);
            $startDateObj = Carbon::parse($request->start_date);
            $endDateObj = Carbon::parse($request->end_date);
            $days = $startDateObj->diffInDays($endDateObj) ?: 1;

            // Check session cart for overlap
            foreach ($cart as $id => $item) {
                if ($item['vehicle_id'] == $vehicle->id) {
                    if ($item['start_date'] < $endDate && $item['end_date'] > $startDate) {
                        return back()->with('error', 'You already have this vehicle in your selection for overlapping dates.');
                    }
                }
            }

            $insurance = $request->insurance_plan_id ? InsurancePlan::find($request->insurance_plan_id) : null;
            $location = Location::find($request->pickup_location_id);

            $cartId = $vehicle->id . '_' . $request->start_date . '_' . $request->end_date;

            $cart[$cartId] = [
                "vehicle_id" => $vehicle->id,
                "name" => $vehicle->make . " " . $vehicle->model,
                "quantity" => 1,
                "price" => $vehicle->daily_rate,
                "image" => $vehicle->formatted_image_url,
                "days" => $days,
                "start_date" => $request->start_date,
                "end_date" => $request->end_date,
                "location_name" => $location->name,
                "location_id" => $location->id,
                "return_location_id" => $request->return_location_id ?? $request->pickup_location_id,
                "insurance_name" => $insurance ? $insurance->name : 'No Insurance',
                "insurance_price" => $insurance ? $insurance->price_per_day : 0,
                "insurance_id" => $insurance ? $insurance->id : null,
            ];
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Vehicle added to booking!');
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'days' => 'required|numeric|min:1'
        ]);

        if (Auth::check()) {
            $parts = explode('_', $request->id);
            if (count($parts) === 3) {
                $item = CartItem::where('user_id', Auth::id())
                    ->where('vehicle_id', $parts[0])
                    ->whereDate('start_date', $parts[1])
                    ->whereDate('end_date', $parts[2])
                    ->first();

                if ($item) {
                    $newEndDate = Carbon::parse($item->start_date)->addDays($request->days);
                    $item->update([
                        'end_date' => $newEndDate,
                    ]);
                }
            }
        } else {
            $cart = session()->get('cart', []);
            if (isset($cart[$request->id])) {
                // For session cart, we need to update the key as well because it contains dates
                $details = $cart[$request->id];
                $newEndDate = Carbon::parse($details['start_date'])->addDays($request->days)->format('Y-m-d');
                
                unset($cart[$request->id]);
                
                $details['end_date'] = $newEndDate;
                $details['days'] = (int)$request->days;
                
                $newId = $details['vehicle_id'] . '_' . $details['start_date'] . '_' . $newEndDate;
                $cart[$newId] = $details;
                
                session()->put('cart', $cart);
            }
        }
        
        return response()->json(['success' => true]);
    }

    public function remove(Request $request)
    {
        $request->validate(['id' => 'required']);

        if (Auth::check()) {
            $parts = explode('_', $request->id);
            if (count($parts) === 3) {
                CartItem::where('user_id', Auth::id())
                    ->where('vehicle_id', $parts[0])
                    ->whereDate('start_date', $parts[1])
                    ->whereDate('end_date', $parts[2])
                    ->delete();
            }
        } else {
            $cart = session()->get('cart', []);
            if (isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
        }

        return response()->json(['success' => true]);
    }

    public function clear()
    {
        if (Auth::check()) {
            CartItem::where('user_id', Auth::id())->delete();
        }
        session()->forget('cart');
        return redirect()->route('home')->with('success', 'Cart cleared.');
    }

}
