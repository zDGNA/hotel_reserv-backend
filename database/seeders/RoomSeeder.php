<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = [
            [
                'name'         => 'Deluxe Room',
                'category'     => 'Deluxe',
                'description'  => 'Kamar nyaman dengan pemandangan kota, cocok untuk perjalanan bisnis maupun liburan. Dilengkapi fasilitas modern dan tempat tidur king size yang mewah.',
                'price'        => 850000,
                'image_url'    => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=800',
                'gallery'      => [
                    'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800',
                    'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=800',
                ],
                'rating'       => 4.5,
                'review_count' => 128,
                'facilities'   => ['WiFi', 'AC', 'TV', 'Minibar', 'Safe Box'],
                'capacity'     => 2,
                'bed_count'    => 1,
                'size'         => 32,
                'is_available' => true,
            ],
            [
                'name'         => 'Deluxe Ocean View',
                'category'     => 'Deluxe',
                'description'  => 'Kamar deluxe dengan pemandangan laut yang memukau dari balkon pribadi. Nikmati sunrise dan sunset langsung dari kamar Anda.',
                'price'        => 1200000,
                'image_url'    => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=800',
                'gallery'      => [
                    'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800',
                ],
                'rating'       => 4.8,
                'review_count' => 95,
                'facilities'   => ['WiFi', 'AC', 'TV', 'Minibar', 'Balkon', 'Bathtub'],
                'capacity'     => 2,
                'bed_count'    => 1,
                'size'         => 38,
                'is_available' => true,
            ],
            [
                'name'         => 'Executive Suite',
                'category'     => 'Suite',
                'description'  => 'Suite mewah dengan ruang tamu terpisah dan layanan butler 24 jam. Sempurna untuk perjalanan bisnis atau momen spesial bersama orang tersayang.',
                'price'        => 2500000,
                'image_url'    => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800',
                'gallery'      => [],
                'rating'       => 4.9,
                'review_count' => 67,
                'facilities'   => ['WiFi', 'AC', 'TV', 'Minibar', 'Living Room', 'Butler', 'Jacuzzi'],
                'capacity'     => 3,
                'bed_count'    => 2,
                'size'         => 65,
                'is_available' => true,
            ],
            [
                'name'         => 'Presidential Suite',
                'category'     => 'Suite',
                'description'  => 'Suite terbaik kami dengan pemandangan panorama 360° dan fasilitas premium kelas dunia. Pengalaman menginap yang tak terlupakan.',
                'price'        => 5000000,
                'image_url'    => 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800',
                'gallery'      => [],
                'rating'       => 5.0,
                'review_count' => 42,
                'facilities'   => ['WiFi', 'AC', 'TV', 'Minibar', 'Living Room', 'Butler', 'Jacuzzi', 'Dining Room'],
                'capacity'     => 4,
                'bed_count'    => 2,
                'size'         => 120,
                'is_available' => true,
            ],
            [
                'name'         => 'Family Room',
                'category'     => 'Family',
                'description'  => 'Kamar luas dirancang khusus untuk keluarga dengan 2 tempat tidur, area bermain anak, dan fasilitas lengkap untuk kenyamanan seluruh keluarga.',
                'price'        => 1500000,
                'image_url'    => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=800',
                'gallery'      => [],
                'rating'       => 4.7,
                'review_count' => 83,
                'facilities'   => ['WiFi', 'AC', 'TV', 'Minibar', 'Kids Area', 'Extra Bed'],
                'capacity'     => 4,
                'bed_count'    => 2,
                'size'         => 48,
                'is_available' => true,
            ],
        ];

        foreach ($rooms as $room) {
            Room::updateOrCreate(['name' => $room['name']], $room);
        }
    }
}
