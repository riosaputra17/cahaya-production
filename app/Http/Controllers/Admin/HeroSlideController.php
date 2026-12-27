<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use App\Services\ImageUploadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HeroSlideController extends Controller
{
    public function __construct(private readonly ImageUploadService $images) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => HeroSlide::orderBy('order')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'button1_text' => ['nullable', 'string', 'max:100'],
            'button1_link' => ['nullable', 'string', 'max:255'],
            'button2_text' => ['nullable', 'string', 'max:100'],
            'button2_link' => ['nullable', 'string', 'max:255'],
            'bg_image' => ['required', 'image', 'max:5120'],
            'thumbnail_image' => ['nullable', 'image', 'max:3072'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $bgPath = $this->images->upload($request->file('bg_image'), 'hero-slides', 1920, 82);
        $thumbPath = $request->hasFile('thumbnail_image')
            ? $this->images->upload($request->file('thumbnail_image'), 'hero-slides/thumbs', 640, 80)
            : $bgPath;

        $maxOrder = (int) HeroSlide::max('order');

        $slide = HeroSlide::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'button1_text' => $validated['button1_text'] ?: 'Layanan Musik',
            'button1_link' => $validated['button1_link'] ?: '#music',
            'button2_text' => $validated['button2_text'] ?: 'Portofolio Event',
            'button2_link' => $validated['button2_link'] ?: '#event',
            'bg_image' => $bgPath,
            'thumbnail_image' => $thumbPath,
            'order' => $maxOrder + 1,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return response()->json([
            'message' => 'Banner utama berhasil ditambahkan.',
            'data' => $slide,
        ], 201);
    }

    public function update(Request $request, HeroSlide $heroSlide): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'button1_text' => ['nullable', 'string', 'max:100'],
            'button1_link' => ['nullable', 'string', 'max:255'],
            'button2_text' => ['nullable', 'string', 'max:100'],
            'button2_link' => ['nullable', 'string', 'max:255'],
            'bg_image' => ['nullable', 'image', 'max:5120'],
            'thumbnail_image' => ['nullable', 'image', 'max:3072'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $bgPath = $heroSlide->bg_image;
        $thumbPath = $heroSlide->thumbnail_image;
        $oldBg = $heroSlide->bg_image;

        if ($request->hasFile('bg_image')) {
            $newBg = $this->images->upload($request->file('bg_image'), 'hero-slides', 1920, 82);
            if ($oldBg && $oldBg !== $thumbPath) {
                $this->images->deleteIfUploaded($oldBg);
            } elseif ($oldBg === $thumbPath && ! $request->hasFile('thumbnail_image')) {
                $this->images->deleteIfUploaded($oldBg);
                $thumbPath = $newBg;
            }
            $bgPath = $newBg;
        }

        if ($request->hasFile('thumbnail_image')) {
            $newThumb = $this->images->upload($request->file('thumbnail_image'), 'hero-slides/thumbs', 640, 80);
            if ($heroSlide->thumbnail_image && $heroSlide->thumbnail_image !== $oldBg) {
                $this->images->deleteIfUploaded($heroSlide->thumbnail_image);
            }
            $thumbPath = $newThumb;
        }

        $heroSlide->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'button1_text' => $validated['button1_text'] ?: 'Layanan Musik',
            'button1_link' => $validated['button1_link'] ?: '#music',
            'button2_text' => $validated['button2_text'] ?: 'Portofolio Event',
            'button2_link' => $validated['button2_link'] ?: '#event',
            'bg_image' => $bgPath,
            'thumbnail_image' => $thumbPath,
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : $heroSlide->is_active,
        ]);

        return response()->json([
            'message' => 'Banner utama berhasil diperbarui.',
            'data' => $heroSlide->fresh(),
        ]);
    }

    public function toggle(HeroSlide $heroSlide): JsonResponse
    {
        $heroSlide->update(['is_active' => ! $heroSlide->is_active]);

        return response()->json([
            'message' => $heroSlide->is_active ? 'Banner ditampilkan di website.' : 'Banner disembunyikan dari website.',
            'data' => $heroSlide,
        ]);
    }

    public function reorder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:hero_slides,id'],
        ]);

        foreach ($validated['ids'] as $index => $id) {
            HeroSlide::whereKey($id)->update(['order' => $index + 1]);
        }

        return response()->json(['message' => 'Urutan banner diperbarui.']);
    }

    public function destroy(HeroSlide $heroSlide): JsonResponse
    {
        $this->images->deleteIfUploaded($heroSlide->bg_image);
        if ($heroSlide->thumbnail_image !== $heroSlide->bg_image) {
            $this->images->deleteIfUploaded($heroSlide->thumbnail_image);
        }

        $heroSlide->delete();

        return response()->json(['message' => 'Banner utama berhasil dihapus.']);
    }
}
