<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Router WiFi AX1800',
                'description' => 'Router WiFi 6 dual-band dengan kecepatan hingga 1800 Mbps. Cocok untuk rumah dan kantor kecil. Mendukung WPA3 dan MU-MIMO untuk koneksi stabil di banyak perangkat.',
                'price' => 850000,
                'stock' => 25,
                'is_active' => true,
            ],
            [
                'name' => 'Access Point Outdoor',
                'description' => 'Access point outdoor tahan cuaca dengan jangkauan hingga 200 meter. Ideal untuk area terbuka, gudang, atau kantor cabang. Mendukung PoE dan manajemen terpusat.',
                'price' => 1250000,
                'stock' => 12,
                'is_active' => true,
            ],
            [
                'name' => 'Switch Managed 16 Port',
                'description' => 'Switch managed 16 port Gigabit dengan fitur VLAN, QoS, dan monitoring trafik. Dirancang untuk kebutuhan jaringan skala kecil hingga menengah.',
                'price' => 2100000,
                'stock' => 8,
                'is_active' => true,
            ],
            [
                'name' => 'Kabel UTP Cat6 (305m)',
                'description' => 'Kabel UTP Cat6 satu roll 305 meter, mendukung kecepatan hingga 1 Gbps. Kualitas premium untuk instalasi jaringan indoor maupun outdoor.',
                'price' => 1450000,
                'stock' => 40,
                'is_active' => true,
            ],
            [
                'name' => 'Modem Fiber ONT',
                'description' => 'Modem fiber optik dengan port Gigabit Ethernet dan WiFi dual-band. Mendukung konfigurasi PPPoE, bridge, dan VLAN.',
                'price' => 650000,
                'stock' => 30,
                'is_active' => true,
            ],
            [
                'name' => 'PoE Injector 48V',
                'description' => 'PoE injector 48V 0.5A untuk memberikan daya pada perangkat jaringan melalui kabel LAN. Praktis untuk instalasi access point dan kamera IP.',
                'price' => 185000,
                'stock' => 50,
                'is_active' => true,
            ],
            [
                'name' => 'Rack Server 12U',
                'description' => 'Rack server 12U dengan konstruksi baja kokoh dan sistem ventilasi. Cocok untuk menyimpan perangkat jaringan dan server skala kecil.',
                'price' => 1750000,
                'stock' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'UPS 1000VA',
                'description' => 'UPS 1000VA dengan teknologi line-interactive, melindungi perangkat dari pemadaman listrik dan lonjakan tegangan. Back-up hingga 15 menit.',
                'price' => 950000,
                'stock' => 18,
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['name' => $product['name']],
                $product
            );
        }
    }
}