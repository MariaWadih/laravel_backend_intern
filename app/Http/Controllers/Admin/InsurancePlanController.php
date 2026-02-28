<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InsurancePlan;
use Illuminate\Http\Request;

class InsurancePlanController extends Controller
{
    public function index()
    {
        $plans = InsurancePlan::all();
        return view('admin.insurance_plans.index', compact('plans'));
    }

    public function create()
    {
        return view('admin.insurance_plans.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'coverage_details' => 'required|string',
            'price_per_day' => 'required|numeric|min:0',
        ]);

        InsurancePlan::create($validated);

        return redirect()->route('admin.insurance-plans.index')->with('success', 'Insurance plan created successfully.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $plan = InsurancePlan::findOrFail($id);
        return view('admin.insurance_plans.edit', compact('plan'));
    }

    public function update(Request $request, string $id)
    {
        $plan = InsurancePlan::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'coverage_details' => 'required|string',
            'price_per_day' => 'required|numeric|min:0',
        ]);

        $plan->update($validated);

        return redirect()->route('admin.insurance-plans.index')->with('success', 'Insurance plan updated successfully.');
    }

    public function destroy(string $id)
    {
        $plan = InsurancePlan::findOrFail($id);
        
        // Safety check: check if any reservations are linked
        if ($plan->reservations()->count() > 0) {
            return redirect()->route('admin.insurance-plans.index')->with('error', 'Cannot delete plan that is linked to existing reservations.');
        }

        $plan->delete();

        return redirect()->route('admin.insurance-plans.index')->with('success', 'Insurance plan deleted successfully.');
    }
}
