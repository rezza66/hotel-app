<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RoomType;

class RoomTypeSeeder extends Seeder
{
    public function run()
    {
        RoomType::create([
            'name' => 'Standard Room',
            'description' => 'Comfortable standard room with basic amenities',
            'price_per_night' => 500000,
            'capacity' => 2,
            'amenities' => ['Air Conditioning', 'TV', 'WiFi', 'Private Bathroom']
        ]);

        RoomType::create([
            'name' => 'Deluxe Room',
            'description' => 'Spacious deluxe room with premium amenities',
            'price_per_night' => 750000,
            'capacity' => 3,
            'amenities' => ['Air Conditioning', 'TV', 'WiFi', 'Private Bathroom', 'Mini Bar', 'Balcony']
        ]);

        RoomType::create([
            'name' => 'Suite',
            'description' => 'Luxurious suite with separate living area',
            'price_per_night' => 1200000,
            'capacity' => 4,
            'amenities' => ['Air Conditioning', 'TV', 'WiFi', 'Private Bathroom', 'Mini Bar', 'Balcony', 'Jacuzzi', 'Room Service']
        ]);
    }
}