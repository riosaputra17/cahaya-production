<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryPhoto;
use App\Services\ImageUploadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GalleryPhotoController extends Controller
{
    public function __construct(private readonly ImageUploadService $images) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => GalleryPhoto::orderBy('order')->orderByDesc('id')->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'max:5120'],
            'images' => ['nullable', 'array', 'max:20'],
            'images.*' => ['image', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $files = [];
        if ($request->hasFile('images')) {
            $files = $request->file('images');
        } elseif ($request->hasFile('image')) {
            $files = [$request->file('image')];
        }

        if (empty($files)) {
            return response()->json([
                'message' => 'Silakan pilih minimal 1 foto untuk diunggah.',
                'errors' => ['images' => ['Silakan pilih minimal 1 foto untuk diunggah.']],
            ], 422);
        }

        $maxOrder = (int) GalleryPhoto::max('order');
        $isActive = $request->boolean('is_active', true);
        $baseTitle = trim((string) ($validated['title'] ?? ''));
        $created = [];

        foreach ($files as $index => $file) {
            $path = $this->images->upload($file, 'gallery-photos', 1400, 82);
            $fallbackName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $title = $baseTitle !== ''
                ? (count($files) > 1 ? "{$baseTitle} #" . ($index + 1) : $baseTitle)
                : str_replace(['_', '-'], ' ', $fallbackName ?: 'Foto Galeri');

            $created[] = GalleryPhoto::create([
                'title' => $title,
                'category' => $validated['category'],
                'image_path' => $path,
                'order' => $maxOrder + $index + 1,
                'is_active' => $isActive,
            ]);
        }

        $count = count($created);

        return response()->json([
            'message' => $count > 1
                ? "{$count} foto berhasil diunggah ke galeri."
                : 'Foto galeri berhasil ditambahkan.',
            'data' => $count === 1 ? $created[0] : $created,
        ], 201);
    }

    public function update(Request $request, GalleryPhoto $galleryPhoto): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $imagePath = $galleryPhoto->image_path;

        if ($request->hasFile('image')) {
            $newPath = $this->images->upload($request->file('image'), 'gallery-photos', 1400, 82);
            $this->images->deleteIfUploaded($galleryPhoto->image_path);
            $imagePath = $newPath;
        }

        $galleryPhoto->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'image_path' => $imagePath,
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : $galleryPhoto->is_active,
        ]);

        return response()->json([
            'message' => 'Foto galeri berhasil diperbarui.',
            'data' => $galleryPhoto->fresh(),
        ]);
    }

    public function toggle(GalleryPhoto $galleryPhoto): JsonResponse
    {
        $galleryPhoto->update(['is_active' => ! $galleryPhoto->is_active]);

        return response()->json([
            'message' => $galleryPhoto->is_active ? 'Foto ditampilkan di galeri.' : 'Foto disembunyikan dari galeri.',
            'data' => $galleryPhoto,
        ]);
    }

    public function reorder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:gallery_photos,id'],
        ]);

        foreach ($validated['ids'] as $index => $id) {
            GalleryPhoto::whereKey($id)->update(['order' => $index + 1]);
        }

        return response()->json(['message' => 'Urutan foto galeri diperbarui.']);
    }

    public function destroy(GalleryPhoto $galleryPhoto): JsonResponse
    {
        $this->images->deleteIfUploaded($galleryPhoto->image_path);
        $galleryPhoto->delete();

        return response()->json(['message' => 'Foto galeri berhasil dihapus.']);
    }
}
