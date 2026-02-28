<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\VehicleCategory;
use App\Models\Vehicle;
use App\Models\Location;
use App\Models\InsurancePlan;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@babiauto.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '0123456789',
        ]);

        // Categories
        $sedan = VehicleCategory::create(['name' => 'Sedan', 'description' => 'Comfortable 4-door cars']);
        $suv = VehicleCategory::create(['name' => 'SUV', 'description' => 'Versatile all-terrain vehicles']);
        $luxury = VehicleCategory::create(['name' => 'Luxury', 'description' => 'Premium high-end vehicles']);

        // Vehicles
        Vehicle::create([
            'category_id' => $sedan->id,
            'make' => 'Toyota',
            'model' => 'Camry',
            'year' => 2024,
            'plate_number' => 'ABC-123',
            'color' => 'Silver',
            'daily_rate' => 50.00,
            'status' => 'available',
        ]);

        Vehicle::create([
            'category_id' => $suv->id,
            'make' => 'Range Rover',
            'model' => 'Vogue',
            'year' => 2024,
            'plate_number' => 'SUV-999',
            'color' => 'Black',
            'daily_rate' => 150.00,
            'status' => 'available',
        ]);

        // Locations
        Location::create(['name' => 'Abidjan Airport', 'address' => 'Airport Rd', 'country' => 'Ivory Coast', 'city' => 'Abidjan']);
        Location::create(['name' => 'Downtown Abidjan', 'address' => 'Plateau District', 'country' => 'Ivory Coast', 'city' => 'Abidjan']);

        // Insurance Plans
        InsurancePlan::create(['name' => 'Basic', 'coverage_details' => 'Third party only', 'price_per_day' => 10.00]);
        InsurancePlan::create(['name' => 'Premium', 'coverage_details' => 'Full coverage, zero deductible', 'price_per_day' => 25.00]);
    }
}
