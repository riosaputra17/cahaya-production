<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HeroSlide;
use App\Models\MusicPackage;
use App\Models\MusicPackageFeature;
use App\Models\WeddingPackage;
use App\Models\WeddingPackageItem;
use App\Models\PortfolioEvent;
use App\Models\GalleryVideo;
use App\Models\GalleryPhoto;
use App\Models\Faq;
use App\Models\SiteSetting;

class LandingPageSeeder extends Seeder
{
    public function run(): void
    {
        // 1. HERO SLIDES
        $slides = [
            [
                'title' => 'Cahaya Production: Your Sound, Your Moment',
                'description' => 'Bekerja sama dengan produser dan musisi terbaik untuk menghadirkan kualitas audio premium di setiap acara Anda.',
                'button1_text' => 'Layanan Musik',
                'button1_link' => '#music',
                'button2_text' => 'Portofolio Event',
                'button2_link' => '#event',
                'bg_image' => '/img/slide.webp',
                'thumbnail_image' => '/img/slide.webp',
                'order' => 1,
            ],
            [
                'title' => 'Elegant Weddings by Cahaya',
                'description' => 'Ciptakan simfoni cinta yang tak terlupakan dengan layanan perencanaan dan hiburan pernikahan eksklusif kami.',
                'button1_text' => 'Paket Wedding',
                'button1_link' => '#wedding',
                'button2_text' => 'Galeri Foto',
                'button2_link' => '#gallery',
                'bg_image' => '/img/slide2.webp',
                'thumbnail_image' => '/img/slide2.webp',
                'order' => 2,
            ],
            [
                'title' => 'Capture Every Precious Memory',
                'description' => 'Layanan dokumentasi foto dan video profesional untuk mengabadikan setiap detik kebahagiaan Anda.',
                'button1_text' => 'Galeri Foto',
                'button1_link' => '#gallery',
                'button2_text' => 'Hubungi Kami',
                'button2_link' => '#contact',
                'bg_image' => '/img/slide3.webp',
                'thumbnail_image' => '/img/slide3.webp',
                'order' => 3,
            ],
        ];
        foreach ($slides as $slide) {
            HeroSlide::create($slide);
        }

        // 2. MUSIC PACKAGES
        $musicPackages = [
            [
                'name' => 'Dangdut Full Live',
                'tier' => 'Grand Concert',
                'scale' => 'Skala Akbar',
                'price' => 30000000,
                'price_display' => 'Rp 30 Juta',
                'is_popular' => true,
                'bg_image' => '/img/product/PriceList3.webp',
                'order' => 1,
                'features' => [
                    'Line Array 20.000 Watt',
                    'Panggung 10x8 & Cover Sound',
                    'Peralatan Musik Full Set',
                    'Lighting Fullset',
                    'Live Streaming 4 Camera',
                    'Genset 2 Unit',
                    'Singer 6 & MC Musik 1',
                ],
            ],
            [
                'name' => 'Band Ambyar Live',
                'tier' => 'Live Band',
                'scale' => 'Skala Menengah',
                'price' => 15000000,
                'price_display' => 'Rp 15 Juta',
                'is_popular' => false,
                'bg_image' => '/img/product/organtunggal1.webp',
                'order' => 2,
                'features' => [
                    'Line Array 10.000 Watt',
                    'Panggung 8x6 & Lighting',
                    'Musik Dangdut & Band',
                    'Lighting Semi Set',
                    'Live Streaming 3 Camera',
                    'Genset 1 Unit',
                    'Singer 5 & MC Musik 1',
                ],
            ],
            [
                'name' => 'Organ Tunggal 1',
                'tier' => 'Organ Plus',
                'scale' => 'Pesta & Gathering',
                'price' => 9000000,
                'price_display' => 'Rp 9 Juta',
                'is_popular' => false,
                'bg_image' => '/img/product/PriceList2.webp',
                'order' => 3,
                'features' => [
                    'Line Array 10.000 Watt',
                    'Panggung 6x6 & Lighting',
                    'Peralatan Musik Full Set',
                    'Lighting Set Organ Tunggal',
                    'Genset 1 Unit',
                    'Singer 4 & MC Musik 1',
                ],
            ],
            [
                'name' => 'Organ Tunggal 2',
                'tier' => 'Organ Basic',
                'scale' => 'Syukuran & Intim',
                'price' => 7000000,
                'price_display' => 'Rp 7 Juta',
                'is_popular' => false,
                'bg_image' => '/img/product/PriceList2.webp',
                'order' => 4,
                'features' => [
                    'Ground Stage 8.000 Watt',
                    'Panggung 6x6',
                    'Peralatan Musik Full Set',
                    'Lighting',
                    'Singer 4 & MC Musik 1',
                ],
            ],
        ];

        foreach ($musicPackages as $pkgData) {
            $features = $pkgData['features'];
            unset($pkgData['features']);
            $pkg = MusicPackage::create($pkgData);
            foreach ($features as $fIndex => $feat) {
                MusicPackageFeature::create([
                    'music_package_id' => $pkg->id,
                    'feature_name' => $feat,
                    'order' => $fIndex + 1,
                ]);
            }
        }

        // 3. WEDDING PACKAGES
        $weddingPackages = [
            [
                'name' => 'Silver Package',
                'price_display' => 'Rp 20 Juta',
                'bg_image' => '/img/product/PriceList_wd2.webp',
                'order' => 1,
                'summary_points' => [
                    'Decoration Lengkap 6 Meter',
                    'Tenda & Perlengkapan',
                    'Make Up Akad & Resepsi',
                    'Dokumentasi Foto & Video',
                ],
                'details' => [
                    'makeUp' => [
                        'Rias Pengantin Akad & Resepsi (1x Ganti)',
                        'Busana Pengantin 2 Pasang',
                        'Rias & Busana 2 Orang Ibu',
                        'Busana 2 Orang Bapak',
                    ],
                    'dekorasi' => [
                        'Pelaminan Modern/Adat 6 Meter',
                        'Taman Pelaminan & Mini Garden',
                        'Standing Flower 4 Buah',
                        'Karpet Jalan',
                        'Kotak Angpao 2 Buah',
                    ],
                    'tenda' => [
                        'Tenda Plafon / Semi Dekor 50 m²',
                        'Kursi Futura + Cover 100 Buah',
                        'Meja Penerima Tamu 2 Set',
                        'Kipas Blower 2 Unit',
                    ],
                    'dokumentasi' => [
                        '1 Fotografer & 1 Videografer',
                        'Semua File Foto Masuk Flashdisk',
                        'Album Kolase 20 Halaman',
                        'Video Cinematic 1 Menit (Reels/TikTok)',
                    ],
                ],
            ],
            [
                'name' => 'Gold Package',
                'price_display' => 'Rp 30 Juta',
                'bg_image' => '/img/product/PriceList_wd1.webp',
                'order' => 2,
                'summary_points' => [
                    'Pelaminan Eksklusif 8 Meter',
                    'Tenda Full Dekorasi VIP',
                    'Make Up Pengantin + Orang Tua + Pagar Ayu',
                    'Dokumentasi Liputan Cinematic',
                ],
                'details' => [
                    'makeUp' => [
                        'Rias Pengantin Akad & Resepsi (2x Ganti)',
                        'Busana Pengantin Eksklusif 3 Pasang',
                        'Rias & Busana 2 Ibu & 2 Bapak',
                        'Rias & Busana 4 Orang Pagar Ayu',
                    ],
                    'dekorasi' => [
                        'Pelaminan Mewah 8 Meter',
                        'Taman Pelaminan Full Fresh Flower',
                        'Gate Masuk / Pintu Masuk Mewah',
                        'Standing Flower 6 Buah',
                        'Spot Foto / Photo Booth 3x2.5 Meter',
                    ],
                    'tenda' => [
                        'Tenda Full Dekorasi VIP 80 m²',
                        'Kursi Futura + Cover + Pita 150 Buah',
                        'Panggung Pelaminan & Panggung Musik',
                        'Kipas Blower 3 Unit',
                    ],
                    'dokumentasi' => [
                        '2 Fotografer & 1 Videografer',
                        'Album Kolase Magazine 2 Buku',
                        'Video Cinematic 3-5 Menit (Full HD)',
                        'Flashdisk 32GB Custom Box',
                    ],
                ],
            ],
            [
                'name' => 'Platinum Package',
                'price_display' => 'Rp 45 Juta',
                'bg_image' => '/img/product/PriceList_wd3.webp',
                'order' => 3,
                'summary_points' => [
                    'Pelaminan Megah 10-12 Meter',
                    'Full Tenda Dekorasi Sentris / Roder',
                    'Make Up MUA Professional + Busana Custom',
                    'Tim Dokumentasi Lengkap Drone + Teaser',
                ],
                'details' => [
                    'makeUp' => [
                        'Rias Pengantin by Senior MUA (Akad & Resepsi)',
                        'Busana Pengantin Premium Unlimited Ganti',
                        'Rias & Busana Lengkap Keluarga Besar & Among Tamu',
                        'Touch-up Standby Hingga Acara Usai',
                    ],
                    'dekorasi' => [
                        'Pelaminan Megah 10 - 12 Meter',
                        'Plafon Bunga Menjuntai & Chandelier Mewah',
                        'Lorong Masuk (Tunnel) Bunga & Karpet Beludru',
                        'Photo Booth Premium & Galeri Foto Pengantin',
                    ],
                    'tenda' => [
                        'Tenda Dekorasi Sentris / Roder Luas > 120 m²',
                        'Kursi Tiffany / Futura Cover Pita 200 Buah',
                        'AC Portable 5 PK (2 Unit) + Blower 4 Unit',
                        'Lighting Dekorasi Ambient Full Set',
                    ],
                    'dokumentasi' => [
                        'Tim Dokumentasi (3 Foto + 2 Video + Drone Aerial)',
                        'Same Day Edit Video Teaser untuk Diputar di Resepsi',
                        '2 Album Kolase Premium Hardcover',
                        'Frame Foto Canvas Besar 60x90 Minimalis',
                    ],
                ],
            ],
        ];

        foreach ($weddingPackages as $wData) {
            $details = $wData['details'];
            unset($wData['details']);
            $wp = WeddingPackage::create($wData);
            $itemOrder = 1;
            foreach ($details as $category => $items) {
                foreach ($items as $itemText) {
                    WeddingPackageItem::create([
                        'wedding_package_id' => $wp->id,
                        'category' => $category,
                        'item_name' => $itemText,
                        'order' => $itemOrder++,
                    ]);
                }
            }
        }

        // 4. PORTFOLIO EVENTS
        $events = [
            [
                'category' => 'Corporate',
                'status' => 'Sukses Terlaksana',
                'title' => 'Family Gathering PT. Shindengen Indonesia',
                'location' => 'Cikarang, Jawa Barat',
                'image' => '/img/event_corp.jpg',
                'order' => 1,
            ],
            [
                'category' => 'Konser & Festival',
                'status' => 'Sukses Terlaksana',
                'title' => 'Pesta Rakyat Cibitung 2025',
                'location' => 'Lapangan Utama Cibitung',
                'image' => '/img/event_konser.jpg',
                'order' => 2,
            ],
            [
                'category' => 'Pensi',
                'status' => 'Sukses Terlaksana',
                'title' => 'Pentas Seni SMAN 1',
                'location' => 'Bekasi, Jawa Barat',
                'image' => '/img/event_pensi.jpg',
                'order' => 3,
            ],
            [
                'category' => 'Private Party',
                'status' => 'Sukses Terlaksana',
                'title' => 'Anniversary Gala Dinner',
                'location' => 'Hotel Aston, Bekasi',
                'image' => '/img/event_gala.jpg',
                'order' => 4,
            ],
            [
                'category' => 'Corporate',
                'status' => 'Sukses Terlaksana',
                'title' => 'Product Launching Exhibition',
                'location' => 'Jakarta Expo Center',
                'image' => '/img/event_launch.jpg',
                'order' => 5,
            ],
        ];
        foreach ($events as $ev) {
            PortfolioEvent::create($ev);
        }

        // 5. GALLERY VIDEOS & PHOTOS
        $videos = [
            [
                'title' => 'Konser Dangdut Full Spesial',
                'youtube_url' => 'https://youtu.be/I1QzqrNyxx8?si=cTTHEhNMOZ8o-Plx',
                'order' => 1,
            ],
            [
                'title' => 'Aftermovie Wedding Platinum',
                'youtube_url' => 'https://youtu.be/ENOREXWFtBE?si=GvNCLOQ54menpK7N',
                'order' => 2,
            ],
            [
                'title' => 'Pentas Seni SMAN 1',
                'youtube_url' => 'https://youtu.be/6CWYvvjIiIw?si=9jnYqhxfWkpWsl9G',
                'order' => 3,
            ],
        ];
        foreach ($videos as $v) {
            GalleryVideo::create($v);
        }

        $photos = [
            ['category' => 'Wedding', 'title' => 'Akad Nikah Outdoor', 'image_path' => '/img/gallery/actor4.webp', 'order' => 1],
            ['category' => 'Event', 'title' => 'Gala Dinner Corporate', 'image_path' => '/img/gallery/actor3.webp', 'order' => 2],
            ['category' => 'Music', 'title' => 'Band Ambyar Stage', 'image_path' => '/img/gallery/actor2.webp', 'order' => 3],
            ['category' => 'Wedding', 'title' => 'Pelaminan Platinum', 'image_path' => '/img/gallery/elvi.webp', 'order' => 4],
            ['category' => 'Music', 'title' => 'Setup Organ Tunggal', 'image_path' => '/img/gallery/gian.webp', 'order' => 5],
            ['category' => 'Event', 'title' => 'Festival Pensi', 'image_path' => '/img/gallery/tenda_2.webp', 'order' => 6],
            ['category' => 'Wedding', 'title' => 'Detail Dekorasi Gold', 'image_path' => '/img/gallery/tenda_3.jpg', 'order' => 7],
            ['category' => 'Event', 'title' => 'Gathering Karyawan', 'image_path' => '/img/gallery/tenda_4.jpg', 'order' => 8],
        ];
        foreach ($photos as $p) {
            GalleryPhoto::create($p);
        }

        // 6. FAQS
        $faqs = [
            [
                'question' => 'Wilayah mana saja yang dicakup oleh layanan Cahaya Production?',
                'answer' => 'Kami berbasis di Bekasi - Cikarang dan secara rutin melayani seluruh area Jabodetabek, Karawang, Purwakarta, Subang, hingga kota-kota lain di Jawa Barat dan sekitarnya.',
                'order' => 1,
            ],
            [
                'question' => 'Kapan tim kru mulai melakukan loading dan instalasi alat di lokasi?',
                'answer' => 'Untuk event panggung besar, konser, atau live streaming, tim kami biasanya melakukan loading H-1 atau minimal 6-8 jam sebelum acara dimulai agar proses soundcheck maksimal dan aman.',
                'order' => 2,
            ],
            [
                'question' => 'Apakah bisa request daftar lagu (setlist) atau konsep khusus?',
                'answer' => 'Sangat bisa. Anda dapat berkoordinasi langsung dengan tim kami untuk menentukan genre, daftar lagu favorit, maupun susunan hiburan khusus sesuai tema acara Anda.',
                'order' => 3,
            ],
            [
                'question' => 'Bagaimana jika kami hanya membutuhkan sewa alat tertentu (genset, lighting, atau sound saja)?',
                'answer' => 'Kami melayani sewa satuan (ala carte) seperti genset silent, panggung rigging, lighting beam, LED videotron, hingga multi-camera streaming. Silakan hubungi admin kami untuk penawaran kustom.',
                'order' => 4,
            ],
            [
                'question' => 'Bagaimana skema pembayaran dan jaminan tanggal booking?',
                'answer' => 'Tanggal acara resmi terkunci setelah pembayaran DP sebesar 30-50%. Sisa pelunasan dapat diselesaikan H-1 atau setelah seluruh setup panggung selesai di lokasi sebelum acara dimulai.',
                'order' => 5,
            ],
        ];
        foreach ($faqs as $faq) {
            Faq::create($faq);
        }

        // 7. SITE SETTINGS
        SiteSetting::create([
            'admin_whatsapp_number' => '6285714777238',
            'default_whatsapp_message' => 'Halo Admin Cahaya Production, saya ingin konsultasi mengenai layanan event / musik / wedding.',
            'instagram_url' => 'https://instagram.com',
            'tiktok_url' => 'https://tiktok.com',
            'youtube_url' => 'https://youtube.com',
            'facebook_url' => 'https://facebook.com',
            'basecamp_location' => 'Bekasi - Cikarang, Jawa Barat',
            'operational_hours' => 'Setiap Hari: 08.00 - 22.00 WIB',
            'specialization_text' => 'Music, Sound, Wedding & Event Organizer',
        ]);
    }
}
