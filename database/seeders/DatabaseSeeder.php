<?php

namespace Database\Seeders;

use App\Models\Accommodation;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Brealls Administrator',
            'email' => 'admin@brealls.test',
            'password' => 'password',
            'role' => 'admin',
            'phone' => '09170000001',
            'address' => 'Brealls Resorts Office',
            'status' => 'active',
        ]);

        $staff = User::create([
            'name' => 'Brealls Receptionist',
            'email' => 'staff@brealls.test',
            'password' => 'password',
            'role' => 'staff',
            'phone' => '09170000002',
            'address' => 'Front Desk',
            'status' => 'active',
        ]);

        $customer = User::create([
            'name' => 'Sample Customer',
            'email' => 'customer@brealls.test',
            'password' => 'password',
            'role' => 'customer',
            'phone' => '09170000003',
            'address' => 'Sample Address',
            'status' => 'active',
        ]);

        $accommodations = [
            ['code' => 'RM-101', 'type' => 'room', 'name' => 'Standard Lodge Room', 'description' => 'Comfortable air-conditioned room ideal for two guests.', 'capacity' => 2, 'price_per_night' => 1800, 'features' => ['Aircon', 'Queen Bed', 'Private Bathroom'], 'status' => 'available'],
            ['code' => 'RM-102', 'type' => 'room', 'name' => 'Family Lodge Room', 'description' => 'Spacious room for small families or groups.', 'capacity' => 4, 'price_per_night' => 3200, 'features' => ['Aircon', 'Two Double Beds', 'TV'], 'status' => 'available'],
            ['code' => 'RM-201', 'type' => 'room', 'name' => 'Deluxe Resort Room', 'description' => 'Premium room with additional lounge space.', 'capacity' => 3, 'price_per_night' => 2800, 'features' => ['Aircon', 'Balcony', 'Mini Fridge'], 'status' => 'available'],
            ['code' => 'CT-01', 'type' => 'cottage', 'name' => 'Poolside Cottage', 'description' => 'Open cottage near the pool area for daytime use.', 'capacity' => 8, 'price_per_night' => 1200, 'features' => ['Poolside', 'Table', 'Benches'], 'status' => 'available'],
            ['code' => 'CT-02', 'type' => 'cottage', 'name' => 'Family Cottage', 'description' => 'Large cottage suited for family gatherings.', 'capacity' => 12, 'price_per_night' => 1800, 'features' => ['Grill Area', 'Long Table', 'Benches'], 'status' => 'available'],
            ['code' => 'CT-03', 'type' => 'cottage', 'name' => 'Garden Cottage', 'description' => 'Quiet garden-side cottage for relaxation.', 'capacity' => 6, 'price_per_night' => 1000, 'features' => ['Garden View', 'Table', 'Power Outlet'], 'status' => 'maintenance'],
        ];

        foreach ($accommodations as $data) {
            Accommodation::create($data);
        }

        $sampleRoom = Accommodation::where('code', 'RM-101')->first();

        $booking = Booking::create([
            'booking_reference' => 'BR-' . now()->format('Ymd') . '-SAMPLE',
            'user_id' => $customer->id,
            'accommodation_id' => $sampleRoom->id,
            'guest_name' => $customer->name,
            'guest_email' => $customer->email,
            'guest_phone' => $customer->phone,
            'check_in_date' => now()->addDays(3)->toDateString(),
            'check_out_date' => now()->addDays(5)->toDateString(),
            'number_of_guests' => 2,
            'status' => 'approved',
            'total_amount' => 3600,
            'special_requests' => 'Near pool area if possible.',
            'approved_by' => $admin->id,
        ]);

        Payment::create([
            'booking_id' => $booking->id,
            'payment_reference' => 'PAY-' . now()->format('Ymd') . '-SAMPLE',
            'amount' => 1800,
            'payment_method' => 'cash',
            'payment_date' => now()->toDateString(),
            'status' => 'partial',
            'recorded_by' => $staff->id,
            'notes' => 'Initial down payment.',
        ]);
    }
}
