<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class SiteSettingController extends Controller
{
    private const SOCIAL_HANDLE_COLUMNS = [
        'whatsapp_handle',
        'instagram_handle',
        'tiktok_handle',
        'youtube_handle',
        'facebook_handle',
    ];

    public function show(): JsonResponse
    {
        $settings = SiteSetting::first();

        if (! $settings) {
            $settings = SiteSetting::create([
                'admin_whatsapp_number' => '6285714777238',
                'basecamp_location' => 'Bekasi - Cikarang, Jawa Barat',
                'operational_hours' => 'Setiap Hari: 08.00 - 22.00 WIB',
                'specialization_text' => 'Music, Sound, Wedding & Event Organizer',
            ]);
        }

        $data = $settings->toArray();
        $hasHandleColumns = Schema::hasColumn('site_settings', 'instagram_handle');

        if (! $hasHandleColumns) {
            $data['whatsapp_handle'] ??= 'Direct Admin';
            $data['instagram_handle'] ??= '@cahayaproduction';
            $data['tiktok_handle'] ??= '@cahayaproduction';
            $data['youtube_handle'] ??= 'Cahaya Official';
            $data['facebook_handle'] ??= 'Cahaya Production';
        }

        return response()->json([
            'data' => $data,
            'has_social_handle_columns' => $hasHandleColumns,
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'admin_whatsapp_number' => ['required', 'string', 'max:30'],
            'whatsapp_handle' => ['nullable', 'string', 'max:100'],
            'default_whatsapp_message' => ['nullable', 'string', 'max:1000'],
            'instagram_handle' => ['nullable', 'string', 'max:100'],
            'instagram_url' => ['nullable', 'string', 'max:255'],
            'tiktok_handle' => ['nullable', 'string', 'max:100'],
            'tiktok_url' => ['nullable', 'string', 'max:255'],
            'youtube_handle' => ['nullable', 'string', 'max:100'],
            'youtube_url' => ['nullable', 'string', 'max:255'],
            'facebook_handle' => ['nullable', 'string', 'max:100'],
            'facebook_url' => ['nullable', 'string', 'max:255'],
            'basecamp_location' => ['nullable', 'string', 'max:255'],
            'operational_hours' => ['nullable', 'string', 'max:255'],
            'specialization_text' => ['nullable', 'string', 'max:255'],
        ]);

        // Normalize WhatsApp number to digits only (62xxx)
        $wa = preg_replace('/\D+/', '', $validated['admin_whatsapp_number']);
        if (str_starts_with($wa, '0')) {
            $wa = '62' . substr($wa, 1);
        }
        $validated['admin_whatsapp_number'] = $wa;

        $hasHandleColumns = Schema::hasColumn('site_settings', 'instagram_handle');
        if (! $hasHandleColumns) {
            foreach (self::SOCIAL_HANDLE_COLUMNS as $col) {
                unset($validated[$col]);
            }
        }

        $settings = SiteSetting::first();
        if ($settings) {
            $settings->update($validated);
        } else {
            $settings = SiteSetting::create($validated);
        }

        return response()->json([
            'message' => $hasHandleColumns
                ? 'Pengaturan kontak & media sosial berhasil disimpan.'
                : 'Pengaturan berhasil disimpan, namun kolom nama sosmed belum tersedia di database. Jalankan `php artisan migrate` terlebih dahulu.',
            'data' => $settings->fresh(),
            'has_social_handle_columns' => $hasHandleColumns,
        ]);
    }
}
