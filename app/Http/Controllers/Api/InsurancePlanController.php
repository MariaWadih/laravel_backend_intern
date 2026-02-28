<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InsurancePlan;
use Illuminate\Http\Request;

class InsurancePlanController extends Controller
{
    public function index()
    {
        return response()->json(InsurancePlan::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'coverage_details' => 'nullable|string',
            'price_per_day' => 'required|numeric|min:0',
        ]);

        $plan = InsurancePlan::create($validated);
        return response()->json($plan, 201);
    }

    public function show(InsurancePlan $insurancePlan)
    {
        return response()->json($insurancePlan);
    }

    public function update(Request $request, InsurancePlan $insurancePlan)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'coverage_details' => 'nullable|string',
            'price_per_day' => 'sometimes|required|numeric|min:0',
        ]);

        $insurancePlan->update($validated);
        return response()->json($insurancePlan);
    }

    public function destroy(InsurancePlan $insurancePlan)
    {
        $insurancePlan->delete();
        return response()->json(null, 204);
    }
}
