<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MusicPackage;
use App\Services\ImageUploadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MusicPackageController extends Controller
{
    public function __construct(private readonly ImageUploadService $images) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => MusicPackage::with('features')->orderBy('order')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'tier' => ['nullable', 'string', 'max:120'],
            'scale' => ['nullable', 'string', 'max:120'],
            'price' => ['nullable', 'integer', 'min:0'],
            'price_display' => ['required', 'string', 'max:100'],
            'bg_image' => ['nullable', 'image', 'max:5120'],
            'is_popular' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'features' => ['nullable'],
        ]);

        $features = $this->parseFeatures($request->input('features'));
        $bgPath = $request->hasFile('bg_image')
            ? $this->images->upload($request->file('bg_image'), 'music-packages', 1200, 82)
            : '/img/product/PriceList3.webp';

        $package = DB::transaction(function () use ($validated, $bgPath, $features, $request) {
            $maxOrder = (int) MusicPackage::max('order');

            $pkg = MusicPackage::create([
                'name' => $validated['name'],
                'tier' => $validated['tier'] ?? null,
                'scale' => $validated['scale'] ?? null,
                'price' => (int) ($validated['price'] ?? 0),
                'price_display' => $validated['price_display'],
                'bg_image' => $bgPath,
                'is_popular' => $request->boolean('is_popular', false),
                'is_active' => $request->boolean('is_active', true),
                'order' => $maxOrder + 1,
            ]);

            foreach ($features as $index => $featureName) {
                $pkg->features()->create([
                    'feature_name' => $featureName,
                    'order' => $index + 1,
                ]);
            }

            return $pkg->load('features');
        });

        return response()->json([
            'message' => 'Paket musik berhasil ditambahkan.',
            'data' => $package,
        ], 201);
    }

    public function update(Request $request, MusicPackage $musicPackage): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'tier' => ['nullable', 'string', 'max:120'],
            'scale' => ['nullable', 'string', 'max:120'],
            'price' => ['nullable', 'integer', 'min:0'],
            'price_display' => ['required', 'string', 'max:100'],
            'bg_image' => ['nullable', 'image', 'max:5120'],
            'is_popular' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'features' => ['nullable'],
        ]);

        $features = $this->parseFeatures($request->input('features'));
        $bgPath = $musicPackage->bg_image;

        if ($request->hasFile('bg_image')) {
            $newPath = $this->images->upload($request->file('bg_image'), 'music-packages', 1200, 82);
            $this->images->deleteIfUploaded($musicPackage->bg_image);
            $bgPath = $newPath;
        }

        $package = DB::transaction(function () use ($musicPackage, $validated, $bgPath, $features, $request) {
            $musicPackage->update([
                'name' => $validated['name'],
                'tier' => $validated['tier'] ?? null,
                'scale' => $validated['scale'] ?? null,
                'price' => (int) ($validated['price'] ?? 0),
                'price_display' => $validated['price_display'],
                'bg_image' => $bgPath,
                'is_popular' => $request->has('is_popular') ? $request->boolean('is_popular') : $musicPackage->is_popular,
                'is_active' => $request->has('is_active') ? $request->boolean('is_active') : $musicPackage->is_active,
            ]);

            if ($request->has('features')) {
                $musicPackage->features()->delete();
                foreach ($features as $index => $featureName) {
                    $musicPackage->features()->create([
                        'feature_name' => $featureName,
                        'order' => $index + 1,
                    ]);
                }
            }

            return $musicPackage->fresh('features');
        });

        return response()->json([
            'message' => 'Paket musik berhasil diperbarui.',
            'data' => $package,
        ]);
    }

    public function toggle(MusicPackage $musicPackage): JsonResponse
    {
        $musicPackage->update(['is_active' => ! $musicPackage->is_active]);

        return response()->json([
            'message' => $musicPackage->is_active ? 'Paket musik ditayangkan.' : 'Paket musik disembunyikan.',
            'data' => $musicPackage->load('features'),
        ]);
    }

    public function reorder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:music_packages,id'],
        ]);

        foreach ($validated['ids'] as $index => $id) {
            MusicPackage::whereKey($id)->update(['order' => $index + 1]);
        }

        return response()->json(['message' => 'Urutan paket musik diperbarui.']);
    }

    public function destroy(MusicPackage $musicPackage): JsonResponse
    {
        $this->images->deleteIfUploaded($musicPackage->bg_image);
        $musicPackage->delete();

        return response()->json(['message' => 'Paket musik berhasil dihapus.']);
    }

    /**
     * @return list<string>
     */
    private function parseFeatures(mixed $raw): array
    {
        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            $raw = is_array($decoded) ? $decoded : explode("\n", $raw);
        }

        if (! is_array($raw)) {
            return [];
        }

        return collect($raw)
            ->map(function ($item) {
                if (is_array($item)) {
                    return trim((string) ($item['feature_name'] ?? ''));
                }

                return trim((string) $item);
            })
            ->filter(fn (string $text) => $text !== '')
            ->values()
            ->all();
    }
}
