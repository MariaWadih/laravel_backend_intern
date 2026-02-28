<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceRecord;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class MaintenanceRecordController extends Controller
{
    public function index()
    {
        $records = MaintenanceRecord::with('vehicle')->latest()->get();
        return view('admin.maintenance.index', compact('records'));
    }

    public function create()
    {
        $vehicles = Vehicle::all();
        return view('admin.maintenance.create', compact('vehicles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'cost' => 'required|numeric|min:0',
            'status' => 'required|in:scheduled,in_progress,completed',
        ]);

        MaintenanceRecord::create($validated);

        return redirect()->route('admin.maintenance.index')->with('success', 'Maintenance record created successfully.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $record = MaintenanceRecord::findOrFail($id);
        $vehicles = Vehicle::all();
        return view('admin.maintenance.edit', compact('record', 'vehicles'));
    }

    public function update(Request $request, string $id)
    {
        $record = MaintenanceRecord::findOrFail($id);

        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'cost' => 'required|numeric|min:0',
            'status' => 'required|in:scheduled,in_progress,completed',
        ]);

        $record->update($validated);

        return redirect()->route('admin.maintenance.index')->with('success', 'Maintenance record updated successfully.');
    }

    public function destroy(string $id)
    {
        $record = MaintenanceRecord::findOrFail($id);
        $record->delete();

        return redirect()->route('admin.maintenance.index')->with('success', 'Maintenance record deleted successfully.');
    }
}
