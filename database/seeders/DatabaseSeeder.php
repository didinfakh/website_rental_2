<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Car;
use App\Models\CarImage;
use App\Models\Faq;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admin
        User::updateOrCreate(
            ['email' => 'admin@dreamdrive.co.id'],
            [
                'name' => 'Admin Dream Drive',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'status' => 'active',
            ]
        );

        // 2. Create Sample Customer
        User::updateOrCreate(
            ['email' => 'john@example.com'],
            [
                'name' => 'John Doe',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'status' => 'active',
            ]
        );

        // 3. Create Cars
        $cars = [
            [
                'brand' => 'Porsche',
                'model' => '911 Carrera S',
                'year' => 2023,
                'category' => 'sports',
                'price_per_day' => 15000000,
                'description' => 'Ikon mobil sport yang memadukan performa murni dengan kenyamanan harian.',
                'status' => 'available',
                'is_featured' => true,
            ],
            [
                'brand' => 'Mercedes-Benz',
                'model' => 'S-Class S 450',
                'year' => 2024,
                'category' => 'sedan',
                'price_per_day' => 8500000,
                'description' => 'Standar kemewahan tertinggi dalam dunia otomotif dengan teknologi mutakhir.',
                'status' => 'available',
                'is_featured' => true,
            ],
            [
                'brand' => 'Lamborghini',
                'model' => 'Urus S',
                'year' => 2023,
                'category' => 'suv',
                'price_per_day' => 25000000,
                'description' => 'SUV tercepat di dunia yang menggabungkan jiwa supercar dengan kepraktisan SUV.',
                'status' => 'available',
                'is_featured' => true,
            ],
            [
                'brand' => 'Ferrari',
                'model' => 'Roma',
                'year' => 2022,
                'category' => 'supercar',
                'price_per_day' => 35000000,
                'description' => 'Gaya hidup La Nuova Dolce Vita dalam balutan desain Italia yang elegan.',
                'status' => 'available',
                'is_featured' => true,
            ],
            [
                'brand' => 'Rolls-Royce',
                'model' => 'Ghost',
                'year' => 2022,
                'category' => 'sedan',
                'price_per_day' => 45000000,
                'description' => 'Ketenangan sempurna dan kemewahan tanpa kompromi untuk perjalanan Anda.',
                'status' => 'available',
                'is_featured' => true,
            ],
        ];

        foreach ($cars as $carData) {
            $car = Car::updateOrCreate(
                ['brand' => $carData['brand'], 'model' => $carData['model']],
                $carData
            );
            
            // Add a placeholder image record if not exists
            if (!$car->images()->where('is_primary', true)->exists()) {
                CarImage::create([
                    'car_id' => $car->id,
                    'image_path' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    'is_primary' => true,
                ]);
            }
        }

        // 4. Create FAQs
        $faqs = [
            [
                'question' => 'Apa syarat utama menyewa mobil di Dream Drive?',
                'answer' => 'Anda wajib memiliki SIM yang masih berlaku, KTP/Paspor, dan kartu kredit untuk jaminan keamanan.',
                'sort_order' => 1,
            ],
            [
                'question' => 'Apakah harga sewa sudah termasuk bahan bakar?',
                'answer' => 'Harga sewa tidak termasuk bahan bakar. Mobil akan diberikan dengan tangki penuh dan diharapkan dikembalikan dengan kondisi yang sama.',
                'sort_order' => 2,
            ],
            [
                'question' => 'Bisakah saya membatalkan pesanan saya?',
                'answer' => 'Pembatalan dapat dilakukan minimal 24 jam sebelum waktu rental dimulai melalui dashboard "Booking Saya".',
                'sort_order' => 3,
            ],
            [
                'question' => 'Apakah ada batasan jarak tempuh?',
                'answer' => 'Untuk sebagian besar armada, kami memberikan jarak tempuh tak terbatas di dalam area kota atau provinsi.',
                'sort_order' => 4,
            ],
        ];

        foreach ($faqs as $faqData) {
            Faq::updateOrCreate(
                ['question' => $faqData['question']],
                $faqData
            );
        }
    }
}
