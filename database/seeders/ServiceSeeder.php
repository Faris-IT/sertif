<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Internet Home 20 Mbps',
                'description' => 'Paket internet rumahan dengan kecepatan hingga 20 Mbps. Cocok untuk kebutuhan browsing, streaming, dan kerja dari rumah. Termasuk modem WiFi dan instalasi gratis.',
                'price' => 250000,
                'speed' => 20,
                'is_active' => true,
            ],
            [
                'name' => 'Internet Home 50 Mbps',
                'description' => 'Paket internet rumahan dengan kecepatan hingga 50 Mbps. Ideal untuk keluarga dengan banyak perangkat, streaming 4K, dan gaming online. Termasuk modem WiFi dual-band.',
                'price' => 350000,
                'speed' => 50,
                'is_active' => true,
            ],
            [
                'name' => 'Internet Bisnis 100 Mbps',
                'description' => 'Paket internet khusus bisnis dengan kecepatan hingga 100 Mbps dan rasio 1:1. Mendukung operasional kantor, cloud aplikasi, dan video conference. Termasuk IP statis dan prioritas support.',
                'price' => 850000,
                'speed' => 100,
                'is_active' => true,
            ],
            [
                'name' => 'Internet Bisnis 200 Mbps',
                'description' => 'Paket internet bisnis dengan kecepatan hingga 200 Mbps simetris. Cocok untuk kantor dengan kebutuhan bandwidth tinggi, server lokal, dan akses cloud. SLA 99% uptime.',
                'price' => 1500000,
                'speed' => 200,
                'is_active' => true,
            ],
            [
                'name' => 'Dedicated Internet 100 Mbps',
                'description' => 'Koneksi internet dedicated 100 Mbps full bandwidth tanpa sharing. Didesain untuk perusahaan dengan kebutuhan kritis dan garansi SLA 99,5%. Termasuk IP publik /29.',
                'price' => 4500000,
                'speed' => 100,
                'is_active' => true,
            ],
            [
                'name' => 'Dedicated Internet 500 Mbps',
                'description' => 'Koneksi internet dedicated 500 Mbps untuk enterprise. Full bandwidth, latency rendah, dan dukungan teknis 24/7. Cocok untuk data center, kantor pusat, atau kebutuhan cloud skala besar.',
                'price' => 15000000,
                'speed' => 500,
                'is_active' => true,
            ],
            [
                'name' => 'Instalasi Jaringan Kantor',
                'description' => 'Jasa instalasi jaringan kantor mencakup perancangan topologi, pemasangan kabel, konfigurasi switch, access point, dan pengujian. Harga per titik, minimal 10 titik.',
                'price' => 750000,
                'speed' => 0,
                'is_active' => true,
            ],
            [
                'name' => 'Maintenance Jaringan Bulanan',
                'description' => 'Layanan maintenance jaringan bulanan: monitoring, pengecekan perangkat, update firmware, dan penanganan gangguan. Ideal untuk kantor yang menginginkan jaringan selalu prima.',
                'price' => 2000000,
                'speed' => 0,
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['name' => $service['name']],
                $service
            );
        }
    }
}