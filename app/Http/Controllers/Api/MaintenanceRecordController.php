<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceRecord;
use Illuminate\Http\Request;

class MaintenanceRecordController extends Controller
{
    public function index(Request $request)
    {
        $query = MaintenanceRecord::query();

        if ($request->has('vehicle_id')) {
            $query->where('vehicle_id', $request->vehicle_id);
        }

        return response()->json($query->with('vehicle')->paginate(10));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'cost' => 'nullable|numeric|min:0',
            'status' => 'required|in:scheduled,in_progress,completed',
        ]);

        $record = MaintenanceRecord::create($validated);
        
        // Update vehicle status if in progress
        if ($record->status === 'in_progress') {
            $record->vehicle->update(['status' => 'maintenance']);
        }

        return response()->json($record, 201);
    }

    public function show(MaintenanceRecord $maintenanceRecord)
    {
        return response()->json($maintenanceRecord->load('vehicle'));
    }

    public function update(Request $request, MaintenanceRecord $maintenanceRecord)
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'sometimes|required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'cost' => 'nullable|numeric|min:0',
            'status' => 'sometimes|required|in:scheduled,in_progress,completed',
        ]);

        $maintenanceRecord->update($validated);

        if ($maintenanceRecord->status === 'in_progress') {
            $maintenanceRecord->vehicle->update(['status' => 'maintenance']);
        } else {
            // Check if there are other in-progress records for this vehicle
            $stillInMaintenance = MaintenanceRecord::where('vehicle_id', $maintenanceRecord->vehicle_id)
                ->where('status', 'in_progress')
                ->where('id', '!=', $maintenanceRecord->id)
                ->exists();
            
            if (!$stillInMaintenance) {
                $maintenanceRecord->vehicle->update(['status' => 'available']);
            }
        }

        return response()->json($maintenanceRecord);
    }

    public function destroy(MaintenanceRecord $maintenanceRecord)
    {
        $vehicleId = $maintenanceRecord->vehicle_id;
        $maintenanceRecord->delete();

        // Check if there are ANY other in-progress records left after deletion
        $stillInMaintenance = MaintenanceRecord::where('vehicle_id', $vehicleId)
            ->where('status', 'in_progress')
            ->exists();

        if (!$stillInMaintenance) {
            \App\Models\Vehicle::where('id', $vehicleId)->update(['status' => 'available']);
        }

        return response()->json(null, 204);
    }
}
