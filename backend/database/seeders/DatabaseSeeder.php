<?php

namespace Database\Seeders;

use App\Models\AuctionInformation;
use App\Models\Car;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@jdm-cars.test'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'country' => 'JP',
            ],
        );

        User::updateOrCreate(
            ['email' => 'staff@jdm-cars.test'],
            [
                'name' => 'Staff',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'country' => 'JP',
            ],
        );

        $samples = [
            [
                'stock_no' => 'JDM-0001',
                'manufacturer' => 'Toyota',
                'model' => 'Supra RZ',
                'year' => 1998,
                'mileage' => 89000,
                'engine' => '2JZ-GTE 3.0L Twin-Turbo',
                'transmission' => 'manual',
                'fuel_type' => 'petrol',
                'auction_grade' => '4.5',
                'color' => 'White',
                'price' => 89500,
                'status' => 'listed',
                'location' => 'Yokohama',
                'description' => 'Iconic A80 Supra RZ. Stock interior, well-maintained service history.',
                'auction' => [
                    'auction_house' => 'USS Yokohama',
                    'inspection_grade' => '4.5',
                    'repair_history' => 'No major accidents recorded.',
                ],
            ],
            [
                'stock_no' => 'JDM-0002',
                'manufacturer' => 'Nissan',
                'model' => 'Skyline GT-R V-Spec',
                'year' => 2002,
                'mileage' => 62000,
                'engine' => 'RB26DETT 2.6L',
                'transmission' => 'manual',
                'fuel_type' => 'petrol',
                'auction_grade' => '4',
                'color' => 'Bayside Blue',
                'price' => 145000,
                'status' => 'listed',
                'location' => 'Nagoya',
                'description' => 'R34 GT-R V-Spec. Bayside Blue. One of the most desirable JDM exports.',
                'auction' => [
                    'auction_house' => 'TAA Kantou',
                    'inspection_grade' => '4',
                    'repair_history' => 'Minor front bumper repaint.',
                ],
            ],
            [
                'stock_no' => 'JDM-0003',
                'manufacturer' => 'Honda',
                'model' => 'NSX Type R',
                'year' => 1995,
                'mileage' => 71000,
                'engine' => 'C30A 3.0L V6',
                'transmission' => 'manual',
                'fuel_type' => 'petrol',
                'auction_grade' => '4.5',
                'color' => 'Championship White',
                'price' => 215000,
                'status' => 'listed',
                'location' => 'Tochigi',
                'description' => 'Championship White NSX-R. Lightweight chassis, manual gearbox, all original.',
                'auction' => [
                    'auction_house' => 'USS Tokyo',
                    'inspection_grade' => '4.5',
                    'repair_history' => 'All original panels.',
                ],
            ],
            [
                'stock_no' => 'JDM-0004',
                'manufacturer' => 'Mazda',
                'model' => 'RX-7 Type RS',
                'year' => 2001,
                'mileage' => 95000,
                'engine' => '13B-REW Twin-Rotor',
                'transmission' => 'manual',
                'fuel_type' => 'petrol',
                'auction_grade' => '4',
                'color' => 'Vintage Red',
                'price' => 62000,
                'status' => 'listed',
                'location' => 'Osaka',
                'description' => 'FD3S RX-7 Type RS. Recently rebuilt apex seals, BBS wheels included.',
                'auction' => null,
            ],
            [
                'stock_no' => 'JDM-0005',
                'manufacturer' => 'Subaru',
                'model' => 'Impreza WRX STi 22B',
                'year' => 1998,
                'mileage' => 41000,
                'engine' => 'EJ22G 2.2L',
                'transmission' => 'manual',
                'fuel_type' => 'petrol',
                'auction_grade' => '4.5',
                'color' => 'WR Blue',
                'price' => 325000,
                'status' => 'reserved',
                'location' => 'Sapporo',
                'description' => 'Limited 22B-STi, one of 400 produced. Numbered example.',
                'auction' => [
                    'auction_house' => 'USS Sapporo',
                    'inspection_grade' => '4.5',
                    'repair_history' => 'Concours-level original condition.',
                ],
            ],
            [
                'stock_no' => 'JDM-0006',
                'manufacturer' => 'Mitsubishi',
                'model' => 'Lancer Evolution VI TME',
                'year' => 2000,
                'mileage' => 78000,
                'engine' => '4G63T 2.0L',
                'transmission' => 'manual',
                'fuel_type' => 'petrol',
                'auction_grade' => '4',
                'color' => 'Scotia White',
                'price' => 58000,
                'status' => 'sold',
                'location' => 'Fukuoka',
                'description' => 'Tommi Mäkinen Edition Evo VI. Recaro seats, Brembos, Enkei wheels.',
                'auction' => null,
            ],
        ];

        foreach ($samples as $data) {
            $auction = $data['auction'] ?? null;
            unset($data['auction']);

            $car = Car::updateOrCreate(['stock_no' => $data['stock_no']], $data);

            if ($auction) {
                AuctionInformation::updateOrCreate(
                    ['car_id' => $car->id],
                    $auction,
                );
            }
        }
    }
}
