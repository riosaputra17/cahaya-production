<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use App\Models\HeroSlide;
use App\Models\MusicPackage;
use App\Models\WeddingPackage;
use App\Models\PortfolioEvent;
use App\Models\GalleryVideo;
use App\Models\GalleryPhoto;
use App\Models\Faq;
use App\Models\SiteSetting;

class LandingPageController extends Controller
{
    public function index(): JsonResponse
    {
        $heroSlides = HeroSlide::where('is_active', true)->orderBy('order')->get();
        $musicPackages = MusicPackage::with('features')->where('is_active', true)->orderBy('order')->get();
        $weddingPackages = WeddingPackage::with('items')->where('is_active', true)->orderBy('order')->get();
        $portfolioEvents = PortfolioEvent::where('is_active', true)->orderBy('order')->get();
        $galleryVideos = GalleryVideo::where('is_active', true)->orderBy('order')->get();
        $galleryPhotos = GalleryPhoto::where('is_active', true)->orderBy('order')->get();
        $faqs = Faq::where('is_active', true)->orderBy('order')->get();
        $settings = SiteSetting::first();

        return response()->json([
            'status' => 'success',
            'data' => [
                'hero_slides' => $heroSlides,
                'music_packages' => $musicPackages,
                'wedding_packages' => $weddingPackages,
                'portfolio_events' => $portfolioEvents,
                'gallery_videos' => $galleryVideos,
                'gallery_photos' => $galleryPhotos,
                'faqs' => $faqs,
                'settings' => $settings,
            ]
        ]);
    }
}
