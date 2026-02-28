<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\VehicleCategory;
use Illuminate\Http\Request;

class VehicleCategoryController extends Controller
{
    public function index()
    {
        return response()->json(VehicleCategory::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:vehicle_categories',
            'description' => 'nullable|string',
        ]);

        $category = VehicleCategory::create($validated);
        return response()->json($category, 201);
    }

    public function show(VehicleCategory $category)
    {
        return response()->json($category->load('vehicles'));
    }

    public function update(Request $request, VehicleCategory $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:vehicle_categories,name,' . $category->id,
            'description' => 'nullable|string',
        ]);

        $category->update($validated);
        return response()->json($category);
    }

    public function destroy(VehicleCategory $category)
    {
        $category->delete();
        return response()->json(null, 204);
    }
}
