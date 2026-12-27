<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\GalleryPhoto;
use App\Models\GalleryVideo;
use App\Models\HeroSlide;
use App\Models\MusicPackage;
use App\Models\PortfolioEvent;
use App\Models\SiteSetting;
use App\Models\WeddingPackage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $heroTotal = HeroSlide::count();
        $heroActive = HeroSlide::where('is_active', true)->count();

        $musicTotal = MusicPackage::count();
        $musicActive = MusicPackage::where('is_active', true)->count();

        $weddingTotal = WeddingPackage::count();
        $weddingActive = WeddingPackage::where('is_active', true)->count();

        $eventTotal = PortfolioEvent::count();
        $eventActive = PortfolioEvent::where('is_active', true)->count();

        $photoTotal = GalleryPhoto::count();
        $photoActive = GalleryPhoto::where('is_active', true)->count();

        $videoTotal = GalleryVideo::count();
        $videoActive = GalleryVideo::where('is_active', true)->count();

        $faqTotal = Faq::count();
        $faqActive = Faq::where('is_active', true)->count();

        $settings = SiteSetting::first();

        // Build practical content health alerts
        $alerts = [];
        if ($heroActive === 0) {
            $alerts[] = [
                'level' => 'warning',
                'title' => 'Belum ada Banner Utama yang tayang',
                'description' => 'Tambahkan atau aktifkan minimal 1 slide agar halaman depan terlihat menarik.',
                'section' => 'hero-slides',
            ];
        }
        if (empty($settings?->admin_whatsapp_number)) {
            $alerts[] = [
                'level' => 'danger',
                'title' => 'Nomor WhatsApp admin belum diisi',
                'description' => 'Lengkapi nomor WhatsApp agar tombol pemesanan di website berjalan dengan benar.',
                'section' => 'settings',
            ];
        }
        if ($musicActive === 0 || $weddingActive === 0) {
            $alerts[] = [
                'level' => 'warning',
                'title' => 'Daftar paket layanan belum lengkap',
                'description' => 'Pastikan Paket Musik dan Paket Wedding memiliki minimal 1 paket yang tayang.',
                'section' => $musicActive === 0 ? 'music-packages' : 'wedding-packages',
            ];
        }
        if ($photoActive < 4) {
            $alerts[] = [
                'level' => 'info',
                'title' => 'Koleksi foto galeri masih sedikit',
                'description' => 'Unggah minimal 4 foto dokumentasi terbaru agar galeri terlihat penuh dan meyakinkan.',
                'section' => 'gallery-photos',
            ];
        }

        // Gather recent updated content items across modules
        $recentItems = collect()
            ->merge(HeroSlide::latest('updated_at')->take(2)->get()->map(fn ($item) => [
                'module' => 'Banner Utama',
                'section' => 'hero-slides',
                'title' => $item->title,
                'image' => $item->bg_image,
                'is_active' => (bool) $item->is_active,
                'updated_at' => $item->updated_at?->toIso8601String(),
            ]))
            ->merge(PortfolioEvent::latest('updated_at')->take(3)->get()->map(fn ($item) => [
                'module' => 'Portofolio Event',
                'section' => 'portfolio-events',
                'title' => $item->title,
                'image' => $item->image,
                'is_active' => (bool) $item->is_active,
                'updated_at' => $item->updated_at?->toIso8601String(),
            ]))
            ->merge(GalleryPhoto::latest('updated_at')->take(3)->get()->map(fn ($item) => [
                'module' => 'Galeri Foto',
                'section' => 'gallery-photos',
                'title' => $item->title,
                'image' => $item->image_path,
                'is_active' => (bool) $item->is_active,
                'updated_at' => $item->updated_at?->toIso8601String(),
            ]))
            ->merge(MusicPackage::latest('updated_at')->take(2)->get()->map(fn ($item) => [
                'module' => 'Paket Musik',
                'section' => 'music-packages',
                'title' => $item->name,
                'image' => $item->bg_image,
                'is_active' => (bool) $item->is_active,
                'updated_at' => $item->updated_at?->toIso8601String(),
            ]))
            ->sortByDesc('updated_at')
            ->take(6)
            ->values();

        // Gallery breakdown by category for quick insight
        $photoCategories = GalleryPhoto::selectRaw('category, count(*) as total')
            ->groupBy('category')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($row) => [
                'category' => $row->category ?: 'Umum',
                'total' => (int) $row->total,
            ]);

        return response()->json([
            'user' => [
                'id' => $request->user()->id,
                'name' => $request->user()->name,
                'email' => $request->user()->email,
            ],
            'stats' => [
                'hero_slides' => ['total' => $heroTotal, 'active' => $heroActive],
                'music_packages' => ['total' => $musicTotal, 'active' => $musicActive],
                'wedding_packages' => ['total' => $weddingTotal, 'active' => $weddingActive],
                'portfolio_events' => ['total' => $eventTotal, 'active' => $eventActive],
                'gallery_photos' => ['total' => $photoTotal, 'active' => $photoActive],
                'gallery_videos' => ['total' => $videoTotal, 'active' => $videoActive],
                'faqs' => ['total' => $faqTotal, 'active' => $faqActive],
            ],
            'alerts' => $alerts,
            'recent_items' => $recentItems,
            'photo_categories' => $photoCategories,
            'settings_summary' => [
                'whatsapp' => $settings?->admin_whatsapp_number,
                'basecamp' => $settings?->basecamp_location,
                'hours' => $settings?->operational_hours,
            ],
        ]);
    }
}
