<template>
    <div class="space-y-6">
        <!-- Welcome Banner -->
        <div class="relative overflow-hidden rounded-lg bg-slate-950 text-white p-6 md:p-8 shadow-lg">
            <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-900/95 to-red-950/80"></div>
            <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-5">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/10 text-red-300 text-[11px] font-bold uppercase tracking-wider mb-3">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        Panel Custom Cepat &amp; Ringan
                    </span>
                    <h2 class="text-2xl md:text-3xl font-extrabold tracking-tight">
                        Halo, {{ user?.name || "Admin" }}!
                    </h2>
                    <p class="text-slate-300 text-sm mt-1.5 max-w-xl">
                        Atur foto, deskripsi, paket layanan, portofolio, dan informasi kontak Cahaya Production dalam satu tempat yang rapi.
                    </p>
                </div>
                <div class="flex flex-wrap gap-2.5 shrink-0">
                    <button
                        type="button"
                        @click="$emit('navigate', 'gallery-photos')"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-md bg-red-600 hover:bg-red-700 text-sm font-bold text-white shadow-lg shadow-red-600/25 transition"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Upload Foto Galeri
                    </button>
                    <a
                        :href="homeUrl"
                        target="_blank"
                        rel="noopener"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-md bg-white/10 hover:bg-white/20 text-sm font-semibold text-white border border-white/15 transition"
                    >
                        Lihat Website
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <!-- Loading Skeleton -->
        <div v-if="loading" class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div v-for="i in 4" :key="i" class="h-28 rounded-lg bg-white border border-slate-200 animate-pulse"></div>
        </div>

        <!-- Main Stats Grid -->
        <div v-else class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <button
                v-for="card in statCards"
                :key="card.section"
                type="button"
                @click="$emit('navigate', card.section)"
                class="text-left group bg-white rounded-lg border border-slate-200 p-5 hover:border-slate-300 hover:shadow-md transition-all"
            >
                <div class="flex items-start justify-between gap-2 mb-3">
                    <div
                        class="w-10 h-10 rounded-md flex items-center justify-center shrink-0"
                        :class="card.iconBg"
                    >
                        <svg class="w-5 h-5" :class="card.iconColor" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="card.icon" />
                        </svg>
                    </div>
                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700">
                        {{ card.active }} tayang
                    </span>
                </div>
                <p class="text-2xl font-extrabold text-slate-900">{{ card.total }}</p>
                <p class="text-xs font-medium text-slate-500 mt-0.5 group-hover:text-slate-800 transition-colors">
                    {{ card.label }}
                </p>
            </button>
        </div>

        <!-- Two Column Info Area -->
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <!-- Left: Health Alerts + Quick Actions + Recent Updates -->
            <div class="xl:col-span-2 space-y-6">
                <!-- Alerts / Checklist -->
                <div class="bg-white rounded-lg border border-slate-200 p-5 md:p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Status Kelengkapan Konten</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Pemeriksaan otomatis agar website selalu informatif</p>
                        </div>
                        <span
                            v-if="!loading && alerts.length === 0"
                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                            Semua Lengkap
                        </span>
                    </div>

                    <div v-if="alerts.length === 0" class="rounded-md bg-emerald-50/70 border border-emerald-200/80 p-4 text-sm text-emerald-800">
                        Mantap! Banner utama, paket layanan, galeri foto, dan kontak WhatsApp sudah siap tayang di website.
                    </div>

                    <div v-else class="space-y-3">
                        <div
                            v-for="(alert, idx) in alerts"
                            :key="idx"
                            class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 rounded-md border p-4"
                            :class="alertClass(alert.level)"
                        >
                            <div class="min-w-0">
                                <p class="text-sm font-bold">{{ alert.title }}</p>
                                <p class="text-xs opacity-85 mt-0.5">{{ alert.description }}</p>
                            </div>
                            <button
                                type="button"
                                @click="$emit('navigate', alert.section)"
                                class="px-3 py-1.5 rounded-lg bg-white/90 hover:bg-white text-xs font-bold text-slate-800 border border-slate-200 shrink-0 transition"
                            >
                                Perbaiki
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Recent Updates -->
                <div class="bg-white rounded-lg border border-slate-200 p-5 md:p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Konten Terakhir Diperbarui</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Klik item untuk langsung membuka modulnya</p>
                        </div>
                    </div>

                    <div v-if="recentItems.length === 0" class="text-center py-8 text-sm text-slate-400">
                        Belum ada aktivitas konten terbaru.
                    </div>

                    <div v-else class="divide-y divide-slate-100">
                        <button
                            v-for="(item, idx) in recentItems"
                            :key="idx"
                            type="button"
                            @click="$emit('navigate', item.section)"
                            class="w-full py-3 first:pt-0 last:pb-0 flex items-center gap-3.5 text-left hover:bg-slate-50 -mx-2 px-2 rounded-md transition"
                        >
                            <img
                                :src="resolveImageUrl(item.image)"
                                :alt="item.title"
                                loading="lazy"
                                class="w-14 h-11 rounded-lg object-cover bg-slate-200 border border-slate-200 shrink-0"
                            />
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold text-slate-900 truncate">{{ item.title }}</p>
                                <div class="flex items-center gap-2 mt-0.5">
                                    <span class="text-[11px] font-medium text-slate-500">{{ item.module }}</span>
                                    <span class="text-slate-300">&bull;</span>
                                    <span class="text-[11px] text-slate-400">{{ formatRelativeTime(item.updated_at) }}</span>
                                </div>
                            </div>
                            <span
                                class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold shrink-0"
                                :class="item.is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500'"
                            >
                                {{ item.is_active ? "Tayang" : "Disembunyikan" }}
                            </span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Right: Quick Actions + Gallery Breakdown + Invoice Next Step Card -->
            <div class="space-y-6">
                <!-- Quick Actions -->
                <div class="bg-white rounded-lg border border-slate-200 p-5 md:p-6">
                    <h3 class="text-base font-bold text-slate-900 mb-3">Aksi Cepat</h3>
                    <div class="grid grid-cols-1 gap-2.5">
                        <button
                            v-for="action in quickActions"
                            :key="action.label"
                            type="button"
                            @click="$emit('navigate', action.section)"
                            class="flex items-center justify-between px-4 py-3 rounded-md border border-slate-200 hover:border-red-300 hover:bg-red-50/40 text-left transition group"
                        >
                            <span class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-lg bg-slate-100 group-hover:bg-red-100 text-slate-600 group-hover:text-red-600 flex items-center justify-center transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="action.icon" />
                                    </svg>
                                </span>
                                <span class="text-sm font-semibold text-slate-800">{{ action.label }}</span>
                            </span>
                            <svg class="w-4 h-4 text-slate-400 group-hover:text-red-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Photo Category Breakdown -->
                <div class="bg-white rounded-lg border border-slate-200 p-5 md:p-6">
                    <h3 class="text-base font-bold text-slate-900 mb-1">Sebaran Foto Galeri</h3>
                    <p class="text-xs text-slate-500 mb-4">Jumlah foto berdasarkan kategori</p>

                    <div v-if="photoCategories.length === 0" class="text-xs text-slate-400">
                        Belum ada foto galeri.
                    </div>
                    <div v-else class="space-y-3">
                        <div v-for="cat in photoCategories" :key="cat.category">
                            <div class="flex items-center justify-between text-xs mb-1">
                                <span class="font-semibold text-slate-700">{{ cat.category }}</span>
                                <span class="font-bold text-slate-900">{{ cat.total }} foto</span>
                            </div>
                            <div class="h-2 rounded-full bg-slate-100 overflow-hidden">
                                <div
                                    class="h-full rounded-full bg-gradient-to-r from-red-500 to-amber-500 transition-all duration-500"
                                    :style="{ width: categoryPercent(cat.total) + '%' }"
                                ></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Invoice Upcoming Card -->
                <div class="rounded-lg bg-gradient-to-br from-amber-50 via-white to-orange-50 border border-amber-200 p-5 md:p-6">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[11px] font-bold uppercase tracking-wider mb-3">
                        Next Step
                    </span>
                    <h3 class="text-base font-bold text-slate-900">Modul Invoice &amp; Tagihan</h3>
                    <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                        Tahap berikutnya: buat invoice langsung dari Paket Musik/Wedding, hitung DP &amp; pelunasan, cetak PDF, dan kirim ke WhatsApp klien.
                    </p>
                    <button
                        type="button"
                        @click="$emit('navigate', 'invoice')"
                        class="mt-4 inline-flex items-center gap-1.5 text-xs font-bold text-amber-800 hover:text-amber-950 transition"
                    >
                        Lihat Rencana Modul Invoice
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import axios from "axios";
import { resolveImageUrl, formatRelativeTime } from "../utils";

const props = defineProps({
    user: { type: Object, default: () => ({}) },
    homeUrl: { type: String, default: "/" },
});

const emit = defineEmits(["navigate", "toast"]);

const loading = ref(true);
const stats = ref({
    hero_slides: { total: 0, active: 0 },
    music_packages: { total: 0, active: 0 },
    wedding_packages: { total: 0, active: 0 },
    portfolio_events: { total: 0, active: 0 },
    gallery_photos: { total: 0, active: 0 },
    gallery_videos: { total: 0, active: 0 },
    faqs: { total: 0, active: 0 },
});
const alerts = ref([]);
const recentItems = ref([]);
const photoCategories = ref([]);

const statCards = computed(() => [
    {
        section: "hero-slides",
        label: "Banner Utama",
        total: stats.value.hero_slides.total,
        active: stats.value.hero_slides.active,
        iconBg: "bg-red-50",
        iconColor: "text-red-600",
        icon: "M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z",
    },
    {
        section: "music-packages",
        label: "Paket Musik & Wedding",
        total: stats.value.music_packages.total + stats.value.wedding_packages.total,
        active: stats.value.music_packages.active + stats.value.wedding_packages.active,
        iconBg: "bg-amber-50",
        iconColor: "text-amber-600",
        icon: "M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3",
    },
    {
        section: "portfolio-events",
        label: "Portofolio Event",
        total: stats.value.portfolio_events.total,
        active: stats.value.portfolio_events.active,
        iconBg: "bg-indigo-50",
        iconColor: "text-indigo-600",
        icon: "M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z",
    },
    {
        section: "gallery-photos",
        label: "Foto & Video Galeri",
        total: stats.value.gallery_photos.total + stats.value.gallery_videos.total,
        active: stats.value.gallery_photos.active + stats.value.gallery_videos.active,
        iconBg: "bg-emerald-50",
        iconColor: "text-emerald-600",
        icon: "M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z",
    },
]);

const quickActions = [
    {
        label: "Atur Banner Utama",
        section: "hero-slides",
        icon: "M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z",
    },
    {
        label: "Edit Paket Musik / Wedding",
        section: "music-packages",
        icon: "M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z",
    },
    {
        label: "Tambah Portofolio Event",
        section: "portfolio-events",
        icon: "M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z",
    },
    {
        label: "Perbarui Info WhatsApp & Sosial",
        section: "settings",
        icon: "M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z",
    },
];

const alertClass = (level) => {
    if (level === "danger") return "bg-red-50 border-red-200 text-red-900";
    if (level === "warning") return "bg-amber-50 border-amber-200 text-amber-900";
    return "bg-sky-50 border-sky-200 text-sky-900";
};

const categoryPercent = (total) => {
    const sum = photoCategories.value.reduce((acc, row) => acc + row.total, 0);
    if (!sum) return 0;
    return Math.max(8, Math.round((total / sum) * 100));
};

const loadDashboard = async () => {
    try {
        loading.value = true;
        const { data } = await axios.get("/admin-api/dashboard");
        stats.value = data.stats;
        alerts.value = data.alerts || [];
        recentItems.value = data.recent_items || [];
        photoCategories.value = data.photo_categories || [];
    } catch {
        emit("toast", { type: "error", message: "Gagal memuat ringkasan dashboard." });
    } finally {
        loading.value = false;
    }
};

onMounted(loadDashboard);
</script>
