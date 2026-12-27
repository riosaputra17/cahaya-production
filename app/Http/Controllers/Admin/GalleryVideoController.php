<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryVideo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GalleryVideoController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => GalleryVideo::orderBy('order')->orderByDesc('id')->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'youtube_url' => ['required', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $maxOrder = (int) GalleryVideo::max('order');

        $video = GalleryVideo::create([
            'title' => $validated['title'],
            'youtube_url' => $validated['youtube_url'],
            'order' => $maxOrder + 1,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return response()->json([
            'message' => 'Video YouTube berhasil ditambahkan.',
            'data' => $video,
        ], 201);
    }

    public function update(Request $request, GalleryVideo $galleryVideo): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'youtube_url' => ['required', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $galleryVideo->update([
            'title' => $validated['title'],
            'youtube_url' => $validated['youtube_url'],
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : $galleryVideo->is_active,
        ]);

        return response()->json([
            'message' => 'Video YouTube berhasil diperbarui.',
            'data' => $galleryVideo->fresh(),
        ]);
    }

    public function toggle(GalleryVideo $galleryVideo): JsonResponse
    {
        $galleryVideo->update(['is_active' => ! $galleryVideo->is_active]);

        return response()->json([
            'message' => $galleryVideo->is_active ? 'Video ditampilkan di galeri.' : 'Video disembunyikan dari galeri.',
            'data' => $galleryVideo,
        ]);
    }

    public function reorder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:gallery_videos,id'],
        ]);

        foreach ($validated['ids'] as $index => $id) {
            GalleryVideo::whereKey($id)->update(['order' => $index + 1]);
        }

        return response()->json(['message' => 'Urutan video diperbarui.']);
    }

    public function destroy(GalleryVideo $galleryVideo): JsonResponse
    {
        $galleryVideo->delete();

        return response()->json(['message' => 'Video YouTube berhasil dihapus.']);
    }
}
