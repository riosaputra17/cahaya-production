<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WeddingPackage;
use App\Services\ImageUploadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WeddingPackageController extends Controller
{
    public function __construct(private readonly ImageUploadService $images) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => WeddingPackage::with('items')->orderBy('order')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price_display' => ['required', 'string', 'max:100'],
            'bg_image' => ['nullable', 'image', 'max:5120'],
            'summary_points' => ['nullable'],
            'items' => ['nullable'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $summaryPoints = $this->parseStringArray($request->input('summary_points'));
        $items = $this->parseItems($request->input('items'));

        $bgPath = $request->hasFile('bg_image')
            ? $this->images->upload($request->file('bg_image'), 'wedding-packages', 1200, 82)
            : '/img/product/PriceList_wd2.webp';

        $package = DB::transaction(function () use ($validated, $bgPath, $summaryPoints, $items, $request) {
            $maxOrder = (int) WeddingPackage::max('order');

            $pkg = WeddingPackage::create([
                'name' => $validated['name'],
                'price_display' => $validated['price_display'],
                'bg_image' => $bgPath,
                'summary_points' => $summaryPoints,
                'is_active' => $request->boolean('is_active', true),
                'order' => $maxOrder + 1,
            ]);

            foreach ($items as $index => $item) {
                $pkg->items()->create([
                    'category' => $item['category'],
                    'item_name' => $item['item_name'],
                    'order' => $index + 1,
                ]);
            }

            return $pkg->load('items');
        });

        return response()->json([
            'message' => 'Paket wedding berhasil ditambahkan.',
            'data' => $package,
        ], 201);
    }

    public function update(Request $request, WeddingPackage $weddingPackage): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price_display' => ['required', 'string', 'max:100'],
            'bg_image' => ['nullable', 'image', 'max:5120'],
            'summary_points' => ['nullable'],
            'items' => ['nullable'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $summaryPoints = $request->has('summary_points')
            ? $this->parseStringArray($request->input('summary_points'))
            : ($weddingPackage->summary_points ?? []);

        $items = $request->has('items') ? $this->parseItems($request->input('items')) : null;
        $bgPath = $weddingPackage->bg_image;

        if ($request->hasFile('bg_image')) {
            $newPath = $this->images->upload($request->file('bg_image'), 'wedding-packages', 1200, 82);
            $this->images->deleteIfUploaded($weddingPackage->bg_image);
            $bgPath = $newPath;
        }

        $package = DB::transaction(function () use ($weddingPackage, $validated, $bgPath, $summaryPoints, $items, $request) {
            $weddingPackage->update([
                'name' => $validated['name'],
                'price_display' => $validated['price_display'],
                'bg_image' => $bgPath,
                'summary_points' => $summaryPoints,
                'is_active' => $request->has('is_active') ? $request->boolean('is_active') : $weddingPackage->is_active,
            ]);

            if ($items !== null) {
                $weddingPackage->items()->delete();
                foreach ($items as $index => $item) {
                    $weddingPackage->items()->create([
                        'category' => $item['category'],
                        'item_name' => $item['item_name'],
                        'order' => $index + 1,
                    ]);
                }
            }

            return $weddingPackage->fresh('items');
        });

        return response()->json([
            'message' => 'Paket wedding berhasil diperbarui.',
            'data' => $package,
        ]);
    }

    public function toggle(WeddingPackage $weddingPackage): JsonResponse
    {
        $weddingPackage->update(['is_active' => ! $weddingPackage->is_active]);

        return response()->json([
            'message' => $weddingPackage->is_active ? 'Paket wedding ditayangkan.' : 'Paket wedding disembunyikan.',
            'data' => $weddingPackage->load('items'),
        ]);
    }

    public function reorder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:wedding_packages,id'],
        ]);

        foreach ($validated['ids'] as $index => $id) {
            WeddingPackage::whereKey($id)->update(['order' => $index + 1]);
        }

        return response()->json(['message' => 'Urutan paket wedding diperbarui.']);
    }

    public function destroy(WeddingPackage $weddingPackage): JsonResponse
    {
        $this->images->deleteIfUploaded($weddingPackage->bg_image);
        $weddingPackage->delete();

        return response()->json(['message' => 'Paket wedding berhasil dihapus.']);
    }

    /**
     * @return list<string>
     */
    private function parseStringArray(mixed $raw): array
    {
        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            $raw = is_array($decoded) ? $decoded : explode("\n", $raw);
        }

        if (! is_array($raw)) {
            return [];
        }

        return collect($raw)
            ->map(fn ($item) => trim((string) $item))
            ->filter(fn (string $text) => $text !== '')
            ->values()
            ->all();
    }

    /**
     * @return list<array{category: string, item_name: string}>
     */
    private function parseItems(mixed $raw): array
    {
        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            $raw = is_array($decoded) ? $decoded : [];
        }

        if (! is_array($raw)) {
            return [];
        }

        $allowed = ['makeUp', 'dekorasi', 'tenda', 'dokumentasi'];

        return collect($raw)
            ->filter(fn ($row) => is_array($row))
            ->map(function (array $row) use ($allowed) {
                $cat = (string) ($row['category'] ?? 'dekorasi');
                return [
                    'category' => in_array($cat, $allowed, true) ? $cat : 'dekorasi',
                    'item_name' => trim((string) ($row['item_name'] ?? '')),
                ];
            })
            ->filter(fn (array $row) => $row['item_name'] !== '')
            ->values()
            ->all();
    }
}
