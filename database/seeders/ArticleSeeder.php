<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'title' => 'Mengenal Perbedaan Internet Rumah dan Internet Bisnis',
                'excerpt' => 'Internet rumah dan bisnis memiliki karakteristik berbeda. Artikel ini membahas perbedaan utama agar Anda bisa memilih paket yang tepat.',
                'content' => "Internet rumah dan internet bisnis sering dianggap sama, padahal keduanya memiliki karakteristik dan kebutuhan yang berbeda.\n\nInternet rumah umumnya menggunakan rasio bandwidth yang dibagi (shared), sehingga kecepatan bisa berubah tergantung jumlah pengguna di jam sibuk. Sebaliknya, internet bisnis sering menawarkan bandwidth simetris (upload dan download setara) serta rasio 1:1 untuk kebutuhan operasional.\n\nSelain itu, internet bisnis umumnya dilengkapi SLA (Service Level Agreement) yang menjamin uptime dan waktu respon gangguan. Fitur seperti IP statis, prioritas support, dan monitoring jaringan juga menjadi pembeda utama.\n\nJika Anda hanya membutuhkan koneksi untuk browsing dan streaming di rumah, paket home sudah cukup. Namun untuk kantor yang bergantung pada aplikasi cloud, video conference, dan server lokal, paket bisnis lebih direkomendasikan.",
                'is_published' => true,
                'published_at' => now()->subDays(10),
            ],
            [
                'title' => 'Tips Memilih Router WiFi untuk Kantor Kecil',
                'excerpt' => 'Router yang tepat bisa membuat jaringan kantor lebih stabil. Simak tips memilih router WiFi untuk kantor kecil berikut.',
                'content' => "Memilih router WiFi untuk kantor kecil bukan sekadar soal harga. Ada beberapa faktor yang perlu dipertimbangkan.\n\nPertama, perhatikan jumlah perangkat yang akan terhubung. Router modern dengan dukungan MU-MIMO lebih cocok untuk banyak perangkat sekaligus.\n\nKedua, cek standar WiFi. Router dengan standar WiFi 6 (802.11ax) menawarkan efisiensi dan kecepatan yang lebih baik dibanding WiFi 5, terutama di area padat.\n\nKetiga, pastikan router mendukung fitur keamanan seperti WPA3 dan guest network. Guest network membantu memisahkan akses tamu dari jaringan internal kantor.\n\nTerakhir, pertimbangkan kemudahan manajemen. Router dengan dashboard terpusat dan dukungan cloud akan memudahkan tim IT dalam memantau jaringan.",
                'is_published' => true,
                'published_at' => now()->subDays(7),
            ],
            [
                'title' => 'Mengapa Kabel UTP Cat6 Masih Relevan di Era WiFi',
                'excerpt' => 'Meskipun WiFi semakin cepat, kabel UTP Cat6 tetap relevan untuk kebutuhan jaringan yang stabil dan aman.',
                'content' => "Banyak yang mengira kabel UTP sudah ketinggalan zaman karena WiFi semakin cepat. Faktanya, kabel UTP Cat6 masih sangat relevan.\n\nPertama, stabilitas. Koneksi kabel tidak terpengaruh gangguan sinyal, interferensi, atau dinding beton. Ini penting untuk perangkat seperti server, printer jaringan, dan CCTV.\n\nKedua, keamanan. Data yang lewat kabel lebih sulit disadap dibanding WiFi. Untuk area dengan data sensitif, kabel tetap pilihan utama.\n\nKetiga, latensi. Kabel UTP Cat6 mendukung kecepatan hingga 1 Gbps dengan latensi rendah, ideal untuk aplikasi real-time.\n\nKombinasi terbaik adalah menggunakan kabel untuk perangkat tetap (server, printer, CCTV) dan WiFi untuk perangkat mobile (laptop, smartphone).",
                'is_published' => true,
                'published_at' => now()->subDays(4),
            ],
            [
                'title' => 'Panduan Singkat Membangun Jaringan Kantor yang Rapi',
                'excerpt' => 'Jaringan kantor yang rapi memudahkan maintenance dan meningkatkan keandalan. Berikut panduan singkatnya.',
                'content' => "Jaringan kantor yang rapi bukan hanya soal estetika, tetapi juga memengaruhi keandalan dan kemudahan maintenance.\n\nLangkah pertama adalah perencanaan topologi. Tentukan titik-titik kabel, posisi switch, dan lokasi access point sebelum instalasi.\n\nGunakan label pada setiap kabel dan port switch. Ini akan sangat membantu saat troubleshooting.\n\nPisahkan jalur kabel listrik dan kabel data untuk mengurangi interferensi.\n\nGunakan rack atau panel yang rapi untuk menampung perangkat aktif seperti switch, router, dan modem. Dokumentasikan setiap perubahan konfigurasi.\n\nTerakhir, lakukan audit jaringan secara berkala untuk memastikan tidak ada kabel longgar, port bermasalah, atau perangkat yang sudah usang.",
                'is_published' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Cara Sederhana Memantau Kesehatan Jaringan Kantor',
                'excerpt' => 'Monitoring jaringan tidak harus mahal. Beberapa cara sederhana berikut bisa membantu memantau kesehatan jaringan kantor.',
                'content' => "Memantau kesehatan jaringan kantor tidak harus menggunakan tools mahal. Beberapa cara sederhana berikut bisa dimulai.\n\nGunakan ping test berkala ke gateway dan DNS publik untuk mendeteksi gangguan koneksi.\n\nAktifkan logging pada router dan switch untuk melihat pola trafik serta potensi ancaman.\n\nGunakan tools gratis seperti SmokePing untuk memantau latensi, atau Zabbix untuk kebutuhan yang lebih lengkap.\n\nLakukan pengecekan fisik perangkat secara rutin, termasuk suhu, lampu indikator, dan kebersihan ventilasi.\n\nTerakhir, siapkan prosedur penanganan gangguan agar tim dapat merespon dengan cepat dan terstruktur.",
                'is_published' => true,
                'published_at' => now()->subDay(),
            ],
            [
                'title' => 'Rencana Pengembangan Layanan di Tahun Mendatang',
                'excerpt' => 'Ringkasan rencana pengembangan layanan PT Solusi Net Nusantara untuk tahun mendatang (draft).',
                'content' => "Artikel ini masih dalam tahap draft dan belum dipublikasikan.\n\nRencana pengembangan layanan akan mencakup peningkatan kapasitas jaringan, penambahan cakupan area, serta penambahan fitur monitoring pelanggan.\n\nDetail akan diumumkan setelah proses finalisasi internal selesai.",
                'is_published' => false,
                'published_at' => null,
            ],
        ];

        foreach ($articles as $article) {
            Article::updateOrCreate(
                ['title' => $article['title']],
                $article
            );
        }
    }
}