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
    private function downloadImage(string $url, string $path): void
    {
        $fullPath = public_path($path);
        if (!file_exists(dirname($fullPath))) {
            mkdir(dirname($fullPath), 0755, true);
        }
        
        // Skip if file already exists to preserve custom/generated images
        if (file_exists($fullPath)) {
            return;
        }

        $content = @file_get_contents($url);
        if ($content !== false) {
            file_put_contents($fullPath, $content);
        }
    }

    public function run(): void
    {
        // Download vehicle images only if missing (ensures they're always present without overwriting custom ones)
        if (!file_exists(public_path('images/vehicles'))) {
            mkdir(public_path('images/vehicles'), 0755, true);
        }

        $this->downloadImage('https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?q=80&w=1000&auto=format&fit=crop', 'images/vehicles/toyota_camry.png');
        $this->downloadImage('https://images.unsplash.com/photo-1561580125-028ee3bd62eb?q=80&w=1000&auto=format&fit=crop', 'images/vehicles/tesla_model_3.png');
        $this->downloadImage('https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?q=80&w=1000&auto=format&fit=crop', 'images/vehicles/honda_accord.png');
        $this->downloadImage('https://images.unsplash.com/photo-1519245659620-e859806a8d3b?q=80&w=1000&auto=format&fit=crop', 'images/vehicles/range_rover_vogue.png');
        $this->downloadImage('https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?q=80&w=1000&auto=format&fit=crop', 'images/vehicles/jeep_wrangler.png');
        $this->downloadImage('https://images.unsplash.com/photo-1555215695-3004980ad54e?q=80&w=1000&auto=format&fit=crop', 'images/vehicles/bmw_x5.png');
        $this->downloadImage('https://images.unsplash.com/photo-1621007947382-bb3c3994e3fb?q=80&w=1000&auto=format&fit=crop', 'images/vehicles/mercedes_s_class.png');
        $this->downloadImage('https://images.unsplash.com/photo-1503376780353-7e6692767b70?q=80&w=1000&auto=format&fit=crop', 'images/vehicles/porsche_911.png');
        $this->downloadImage('https://images.pexels.com/photos/7144230/pexels-photo-7144230.jpeg?auto=compress&cs=tinysrgb&w=1200', 'images/vehicles/rolls_royce_ghost.png');

        // Admin user
        User::updateOrCreate(
            ['email' => 'admin@babiauto.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '0123456789',
            ]
        );

        // Categories
        $sedan = VehicleCategory::updateOrCreate(['name' => 'Sedan'], ['description' => 'Comfortable 4-door cars']);
        $suv = VehicleCategory::updateOrCreate(['name' => 'SUV'], ['description' => 'Versatile all-terrain vehicles']);
        $luxury = VehicleCategory::updateOrCreate(['name' => 'Luxury'], ['description' => 'Premium high-end vehicles']);

        // Vehicles
        Vehicle::updateOrCreate(
            ['plate_number' => 'ABC-123'],
            [
                'category_id' => $sedan->id,
                'make' => 'Toyota',
                'model' => 'Camry',
                'year' => 2024,
                'color' => 'Silver',
                'daily_rate' => 50.00,
                'status' => 'available',
                'image_url' => 'images/vehicles/toyota_camry.png',
            ]
        );

        Vehicle::updateOrCreate(
            ['plate_number' => 'TSL-001'],
            [
                'category_id' => $sedan->id,
                'make' => 'Tesla',
                'model' => 'Model 3',
                'year' => 2023,
                'color' => 'White',
                'daily_rate' => 85.00,
                'status' => 'available',
                'image_url' => 'images/vehicles/tesla_model_3.png',
            ]
        );

        Vehicle::updateOrCreate(
            ['plate_number' => 'HND-555'],
            [
                'category_id' => $sedan->id,
                'make' => 'Honda',
                'model' => 'Accord',
                'year' => 2024,
                'color' => 'Blue',
                'daily_rate' => 55.00,
                'status' => 'available',
                'image_url' => 'images/vehicles/honda_accord.png',
            ]
        );

        Vehicle::updateOrCreate(
            ['plate_number' => 'SUV-999'],
            [
                'category_id' => $suv->id,
                'make' => 'Range Rover',
                'model' => 'Vogue',
                'year' => 2024,
                'color' => 'Black',
                'daily_rate' => 150.00,
                'status' => 'available',
                'image_url' => 'images/vehicles/range_rover_vogue.png',
            ]
        );

        Vehicle::updateOrCreate(
            ['plate_number' => 'JEP-4X4'],
            [
                'category_id' => $suv->id,
                'make' => 'Jeep',
                'model' => 'Wrangler',
                'year' => 2024,
                'color' => 'Yellow',
                'daily_rate' => 75.00,
                'status' => 'available',
                'image_url' => 'images/vehicles/jeep_wrangler.png',
            ]
        );

        Vehicle::updateOrCreate(
            ['plate_number' => 'BMW-777'],
            [
                'category_id' => $suv->id,
                'make' => 'BMW',
                'model' => 'X5',
                'year' => 2024,
                'color' => 'Black',
                'daily_rate' => 120.00,
                'status' => 'available',
                'image_url' => 'images/vehicles/bmw_x5.png',
            ]
        );

        // Luxury
        Vehicle::updateOrCreate(
            ['plate_number' => 'LUX-001'],
            [
                'category_id' => $luxury->id,
                'make' => 'Mercedes-Benz',
                'model' => 'S-Class',
                'year' => 2024,
                'color' => 'Black',
                'daily_rate' => 250.00,
                'status' => 'available',
                'image_url' => 'images/vehicles/mercedes_s_class.png',
            ]
        );

        Vehicle::updateOrCreate(
            ['plate_number' => 'LUX-911'],
            [
                'category_id' => $luxury->id,
                'make' => 'Porsche',
                'model' => '911 Carrera',
                'year' => 2024,
                'color' => 'Blue',
                'daily_rate' => 300.00,
                'status' => 'available',
                'image_url' => 'images/vehicles/porsche_911.png',
            ]
        );

        Vehicle::updateOrCreate(
            ['plate_number' => 'LUX-RR1'],
            [
                'category_id' => $luxury->id,
                'make' => 'Rolls-Royce',
                'model' => 'Ghost',
                'year' => 2024,
                'color' => 'White',
                'daily_rate' => 500.00,
                'status' => 'available',
                'image_url' => 'images/vehicles/rolls_royce_ghost.png',
            ]
        );

        // Locations
        Location::updateOrCreate(['name' => 'Abidjan Airport'], ['address' => 'Airport Rd', 'country' => 'Ivory Coast', 'city' => 'Abidjan']);
        Location::updateOrCreate(['name' => 'Downtown Abidjan'], ['address' => 'Plateau District', 'country' => 'Ivory Coast', 'city' => 'Abidjan']);

        // Insurance Plans
        InsurancePlan::updateOrCreate(['name' => 'Basic'], ['coverage_details' => 'Third party only', 'price_per_day' => 10.00]);
        InsurancePlan::updateOrCreate(['name' => 'Premium'], ['coverage_details' => 'Full coverage, zero deductible', 'price_per_day' => 25.00]);
    }
}
