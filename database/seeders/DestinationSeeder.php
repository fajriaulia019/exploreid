<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\Province;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class DestinationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            $admin = User::first();
        }

        // Get key models
        $bali = Province::where('name', 'Bali')->first();
        $yogyakarta = Province::where('name', 'D.I. Yogyakarta')->first();
        $jawaTimur = Province::where('name', 'Jawa Timur')->first();
        $jawaTengah = Province::where('name', 'Jawa Tengah')->first();
        $papuaBarat = Province::where('name', 'Papua Barat')->first();
        $dkiJakarta = Province::where('name', 'DKI Jakarta')->first();
        $jawaBarat = Province::where('name', 'Jawa Barat')->first();
        $sumateraUtara = Province::where('name', 'Sumatera Utara')->first();
        $ntt = Province::where('name', 'Nusa Tenggara Timur')->first();

        $pantai = Category::where('name', 'Pantai')->first();
        $gunung = Category::where('name', 'Gunung')->first();
        $alam = Category::where('name', 'Alam')->first();
        $sejarah = Category::where('name', 'Sejarah')->first();
        $airTerjun = Category::where('name', 'Air Terjun')->first();
        $religi = Category::where('name', 'Religi')->first();

        $destinations = [
            [
                'province_id' => $papuaBarat->id,
                'category_id' => $alam->id,
                'user_id' => $admin->id,
                'title' => 'Kepulauan Raja Ampat',
                'slug' => 'kepulauan-raja-ampat',
                'excerpt' => 'Surga bawah laut terindah di dunia dengan gugusan pulau karang menakjubkan.',
                'description' => 'Kepulauan Raja Ampat merupakan kepulauan yang terletak di barat bagian Semenanjung Kepala Burung (Vogelkop) Pulau Papua. Raja Ampat terkenal sebagai salah satu destinasi wisata bawah laut terbaik di dunia. Daerah ini memiliki keanekaragaman hayati laut tertinggi di dunia, dengan berbagai spesies terumbu karang berkualitas tinggi dan ikan karang warna-warni yang memanjakan mata para penyelam.',
                'location' => 'Kabupaten Raja Ampat, Papua Barat',
                'ticket_price' => 500000,
                'opening_hours' => '24 Jam',
                'maps_url' => 'https://maps.app.goo.gl/wKx6kHj1U4Yy7pYCA',
                'image' => 'https://commons.wikimedia.org/wiki/Special:FilePath/Raja_Ampat_1.jpg',
                'status' => 'published',
            ],
            [
                'province_id' => $jawaTengah->id,
                'category_id' => $sejarah->id,
                'user_id' => $admin->id,
                'title' => 'Candi Borobudur',
                'slug' => 'candi-borobudur',
                'excerpt' => 'Candi Buddha terbesar di dunia yang merupakan salah satu mahakarya arsitektur kuno.',
                'description' => 'Candi Borobudur adalah candi Buddha terbesar di dunia yang dibangun pada masa dinasti Syailendra. Candi ini dihiasi dengan 2.672 panel relief dan 504 arca Buddha. Borobudur diakui sebagai Situs Warisan Dunia UNESCO dan merupakan salah satu destinasi ziarah keagamaan Buddha serta wisata sejarah paling populer di Indonesia.',
                'location' => 'Magelang, Jawa Tengah',
                'ticket_price' => 50000,
                'opening_hours' => '06:00 - 17:00 WIB',
                'maps_url' => 'https://maps.app.goo.gl/3wD7n5wN1X9kP1bC9',
                'image' => 'https://commons.wikimedia.org/wiki/Special:FilePath/Borobudur-Nothwest-view.jpg',
                'status' => 'published',
            ],
            [
                'province_id' => $jawaTimur->id,
                'category_id' => $gunung->id,
                'user_id' => $admin->id,
                'title' => 'Gunung Bromo',
                'slug' => 'gunung-bromo',
                'excerpt' => 'Menikmati keindahan matahari terbit dari ketinggian dengan pemandangan kawah aktif Bromo.',
                'description' => 'Gunung Bromo berada di dalam Taman Nasional Bromo Tengger Semeru. Gunung magis setinggi 2.329 meter di atas permukaan laut ini terkenal dengan pemandangan padang pasirnya yang luas (kaldera) dan pemandangan sunrise-nya yang spektakuler dari Penanjakan. Pengunjung dapat menaiki jeep atau kuda melintasi lautan pasir menuju kaki tangga kawah Bromo.',
                'location' => 'Probolinggo, Jawa Timur',
                'ticket_price' => 35000,
                'opening_hours' => '24 Jam',
                'maps_url' => 'https://maps.app.goo.gl/3wD7n5wN1X9kP1bC9',
                'image' => 'https://commons.wikimedia.org/wiki/Special:FilePath/Mount_Bromo.jpg',
                'status' => 'published',
            ],
            [
                'province_id' => $bali->id,
                'category_id' => $pantai->id,
                'user_id' => $admin->id,
                'title' => 'Pantai Kuta',
                'slug' => 'pantai-kuta',
                'excerpt' => 'Pantai pasir putih ikonik Bali yang terkenal dengan keindahan matahari terbenam.',
                'description' => 'Pantai Kuta adalah destinasi wisata pantai paling terkenal di Bali sejak awal tahun 1970-an. Pantai ini memiliki garis pantai yang panjang berbentuk bulan sabit, ombak yang bagus untuk berselancar, dan pemandangan sunset yang sangat romantis. Kuta adalah pusat turisme yang dinamis di Bali.',
                'location' => 'Kuta, Kabupaten Badung, Bali',
                'ticket_price' => 0,
                'opening_hours' => '24 Jam',
                'maps_url' => 'https://maps.app.goo.gl/3wD7n5wN1X9kP1bC9',
                'image' => 'https://commons.wikimedia.org/wiki/Special:FilePath/Kuta_Beach.JPG',
                'status' => 'published',
            ],
            [
                'province_id' => $bali->id,
                'category_id' => $pantai->id,
                'user_id' => $admin->id,
                'title' => 'Pura Tanah Lot',
                'slug' => 'pura-tanah-lot',
                'excerpt' => 'Keindahan pura suci Hindu di atas bongkahan batu karang besar di pinggir laut.',
                'description' => 'Tanah Lot adalah salah satu destinasi wisata paling terkenal di Bali, menampilkan pura Hindu yang bertengger di atas bongkahan batu besar di lepas pantai. Saat air laut pasang, pura ini tampak terapung di tengah laut. Keindahan siluet pura saat matahari terbenam merupakan pemandangan magis yang dicari setiap wisatawan.',
                'location' => 'Tabanan, Bali',
                'ticket_price' => 20000,
                'opening_hours' => '07:00 - 19:00 WITA',
                'maps_url' => 'https://maps.app.goo.gl/3wD7n5wN1X9kP1bC9',
                'image' => 'https://commons.wikimedia.org/wiki/Special:FilePath/Tanah_Lot.jpg',
                'status' => 'published',
            ],
            [
                'province_id' => $jawaTimur->id,
                'category_id' => $airTerjun->id,
                'user_id' => $admin->id,
                'title' => 'Air Terjun Tumpak Sewu',
                'slug' => 'air-terjun-tumpak-sewu',
                'excerpt' => 'Air terjun unik mirip tirai raksasa yang mengalir di tebing melingkar rimbun.',
                'description' => 'Air Terjun Tumpak Sewu atau yang sering dijuluki Niagara dari Indonesia adalah air terjun dengan formasi tebing melingkar setinggi kurang lebih 120 meter. Aliran airnya yang menyebar tampak seperti tirai raksasa alami. Keasrian alam sekitarnya yang masih terjaga menjadikan tempat ini petualangan favorit penjelajah alam bawah tebing.',
                'location' => 'Lumajang, Jawa Timur',
                'ticket_price' => 10000,
                'opening_hours' => '07:00 - 15:00 WIB',
                'maps_url' => 'https://maps.app.goo.gl/3wD7n5wN1X9kP1bC9',
                'image' => 'https://commons.wikimedia.org/wiki/Special:FilePath/Tumpak_sewu.jpg',
                'status' => 'published',
            ],
            [
                'province_id' => $sumateraUtara->id,
                'category_id' => $alam->id,
                'user_id' => $admin->id,
                'title' => 'Danau Toba',
                'slug' => 'danau-toba',
                'excerpt' => 'Danau vulkanik raksasa yang menakjubkan dengan Pulau Samosir di tengahnya.',
                'description' => 'Danau Toba adalah danau tekto-vulkanik terbesar di Asia Tenggara yang terbentuk akibat letusan supervolcano puluhan ribu tahun lalu. Di tengah danau megah ini terdapat Pulau Samosir, pusat kebudayaan Batak Toba yang memikat. Dikelilingi perbukitan hijau yang asri, keindahan panorama Danau Toba merupakan ikon pariwisata Sumatera Utara yang mendunia.',
                'location' => 'Samosir, Sumatera Utara',
                'ticket_price' => 15000,
                'opening_hours' => '24 Jam',
                'maps_url' => 'https://maps.app.goo.gl/kX8Fw9C1U4Yy7pYCE',
                'image' => 'https://commons.wikimedia.org/wiki/Special:FilePath/Lake_Toba.jpg',
                'status' => 'published',
            ],
            [
                'province_id' => $dkiJakarta->id,
                'category_id' => $sejarah->id,
                'user_id' => $admin->id,
                'title' => 'Monumen Nasional (Monas)',
                'slug' => 'monumen-nasional-monas',
                'excerpt' => 'Monumen peringatan setinggi 132 meter sebagai lambang perjuangan rakyat Indonesia.',
                'description' => 'Monumen Nasional atau populer disingkat Monas adalah monumen peringatan yang didirikan untuk mengenang perlawanan dan perjuangan rakyat Indonesia dalam merebut kemerdekaan dari pemerintahan kolonial Hindia Belanda. Di bagian dasar monumen terdapat Museum Sejarah Nasional Indonesia, dan pengunjung dapat naik ke pelataran puncak untuk menikmati lanskap kota Jakarta dari ketinggian.',
                'location' => 'Jakarta Pusat, DKI Jakarta',
                'ticket_price' => 20000,
                'opening_hours' => '08:00 - 16:00 WIB',
                'maps_url' => 'https://maps.app.goo.gl/3wD7n5wN1X8kP1bC9',
                'image' => 'https://commons.wikimedia.org/wiki/Special:FilePath/Monumen_Nasional%2C_Jakarta%2C_Indonesia.jpg',
                'status' => 'published',
            ],
            [
                'province_id' => $jawaBarat->id,
                'category_id' => $alam->id,
                'user_id' => $admin->id,
                'title' => 'Kawah Putih Ciwidey',
                'slug' => 'kawah-putih-ciwidey',
                'excerpt' => 'Danau kawah belerang vulkanik berair putih kehijauan yang eksotis di Bandung.',
                'description' => 'Kawah Putih adalah sebuah danau kawah kawah vulkanik dari Gunung Patuha yang terletak di Ciwidey, Jawa Barat. Danau kawah ini memiliki air yang sangat putih kehijauan akibat kandungan belerang yang tinggi di dalamnya. Keasrian pepohonan cantigi yang meranggas dipadu kabut gunung yang sering turun memberikan nuansa magis bagi para pelancong.',
                'location' => 'Ciwidey, Bandung, Jawa Barat',
                'ticket_price' => 30000,
                'opening_hours' => '07:30 - 17:00 WIB',
                'maps_url' => 'https://maps.app.goo.gl/wKx6kHj1U4Yy7pYCA',
                'image' => 'https://commons.wikimedia.org/wiki/Special:FilePath/Kawah_Putih.jpg',
                'status' => 'published',
            ],
            [
                'province_id' => $ntt->id,
                'category_id' => $alam->id,
                'user_id' => $admin->id,
                'title' => 'Taman Nasional Komodo',
                'slug' => 'taman-nasional-komodo',
                'excerpt' => 'Habitat asli kadal purba terbesar di dunia, Komodo, dengan keindahan pantai pink.',
                'description' => 'Taman Nasional Komodo terletak di daerah Kepulauan Nusa Tenggara Barat/Timur. Merupakan situs warisan dunia UNESCO yang didirikan untuk melindungi kadal raksasa purba Komodo (Varanus komodoensis). Kawasan ini juga mencakup Pantai Pink (Pink Beach) yang eksotis dan spot menyelam kelas dunia seperti Manta Point.',
                'location' => 'Manggarai Barat, Nusa Tenggara Timur',
                'ticket_price' => 150000,
                'opening_hours' => '07:00 - 17:00 WITA',
                'maps_url' => 'https://maps.app.goo.gl/3wD7n5wN1X9kP1bE4',
                'image' => 'https://commons.wikimedia.org/wiki/Special:FilePath/Komodo_dragon_%28Varanus_komodoensis%29.jpg',
                'status' => 'published',
            ],
            [
                'province_id' => $yogyakarta->id,
                'category_id' => $sejarah->id,
                'user_id' => $admin->id,
                'title' => 'Cagar Budaya Candi Prambanan',
                'slug' => 'candi-prambanan',
                'excerpt' => 'Kompleks candi Hindu terindah di Asia Tenggara yang menjulang megah di Yogyakarta.',
                'description' => 'Candi Prambanan atau Candi Rara Jonggrang adalah kompleks candi Hindu terbesar di Indonesia yang dibangun pada abad ke-9 Masehi. Candi ini dipersembahkan untuk Trimurti, tiga dewa utama Hindu. Karakteristik arsitektur Prambanan berciri tinggi ramping dan kaya akan relief epos Ramayana serta Krishnayana.',
                'location' => 'Sleman, D.I. Yogyakarta',
                'ticket_price' => 50000,
                'opening_hours' => '06:30 - 17:00 WIB',
                'maps_url' => 'https://maps.app.goo.gl/3wD7n5wN1X9kP2aE4',
                'image' => 'https://commons.wikimedia.org/wiki/Special:FilePath/Prambanan_Temple_Yogyakarta_Indonesia.jpg',
                'status' => 'published',
            ],
        ];

        foreach ($destinations as $dest) {
            Destination::create($dest);
        }
    }
}
