<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortfolioEvent;
use App\Services\ImageUploadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PortfolioEventController extends Controller
{
    public function __construct(private readonly ImageUploadService $images) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => PortfolioEvent::orderBy('order')->orderByDesc('event_date')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'status' => ['nullable', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:255'],
            'event_date' => ['nullable', 'date'],
            'image' => ['required', 'image', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $imagePath = $this->images->upload($request->file('image'), 'portfolio-events', 1400, 82);
        $maxOrder = (int) PortfolioEvent::max('order');

        $event = PortfolioEvent::create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'status' => $validated['status'] ?: 'Sukses Terlaksana',
            'location' => $validated['location'],
            'event_date' => $validated['event_date'] ?: null,
            'image' => $imagePath,
            'order' => $maxOrder + 1,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return response()->json([
            'message' => 'Portofolio event berhasil ditambahkan.',
            'data' => $event,
        ], 201);
    }

    public function update(Request $request, PortfolioEvent $portfolioEvent): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'status' => ['nullable', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:255'],
            'event_date' => ['nullable', 'date'],
            'image' => ['nullable', 'image', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $imagePath = $portfolioEvent->image;

        if ($request->hasFile('image')) {
            $newPath = $this->images->upload($request->file('image'), 'portfolio-events', 1400, 82);
            $this->images->deleteIfUploaded($portfolioEvent->image);
            $imagePath = $newPath;
        }

        $portfolioEvent->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'status' => $validated['status'] ?: 'Sukses Terlaksana',
            'location' => $validated['location'],
            'event_date' => $validated['event_date'] ?: null,
            'image' => $imagePath,
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : $portfolioEvent->is_active,
        ]);

        return response()->json([
            'message' => 'Portofolio event berhasil diperbarui.',
            'data' => $portfolioEvent->fresh(),
        ]);
    }

    public function toggle(PortfolioEvent $portfolioEvent): JsonResponse
    {
        $portfolioEvent->update(['is_active' => ! $portfolioEvent->is_active]);

        return response()->json([
            'message' => $portfolioEvent->is_active ? 'Portofolio ditayangkan.' : 'Portofolio disembunyikan.',
            'data' => $portfolioEvent,
        ]);
    }

    public function reorder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:portfolio_events,id'],
        ]);

        foreach ($validated['ids'] as $index => $id) {
            PortfolioEvent::whereKey($id)->update(['order' => $index + 1]);
        }

        return response()->json(['message' => 'Urutan portofolio diperbarui.']);
    }

    public function destroy(PortfolioEvent $portfolioEvent): JsonResponse
    {
        $this->images->deleteIfUploaded($portfolioEvent->image);
        $portfolioEvent->delete();

        return response()->json(['message' => 'Portofolio event berhasil dihapus.']);
    }
}
