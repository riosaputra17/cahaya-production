<template>
    <div class="max-w-4xl">
        <div v-if="loading" class="h-96 rounded-lg bg-white border border-slate-200 animate-pulse"></div>

        <form v-else @submit.prevent="saveSettings" class="space-y-6">
            <!-- Notice if migration hasn't been run yet -->
            <div
                v-if="!hasSocialHandleColumns"
                class="flex items-start gap-3 rounded-lg border border-amber-200 bg-amber-50 px-5 py-4 text-sm text-amber-900"
            >
                <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86l-7.4 12.82A1 1 0 003.75 18h16.5a1 1 0 00.86-1.5l-7.4-12.82a1 1 0 00-1.72 0z" />
                </svg>
                <div class="text-xs leading-relaxed">
                    <p class="font-bold">Kolom Nama Media Sosial Belum Dimigrasi</p>
                    <p class="mt-0.5">
                        Jalankan perintah <code class="px-1.5 py-0.5 rounded bg-amber-100 font-mono text-amber-950">php artisan migrate</code> agar perubahan <strong>Nama / Username Sosmed</strong> dapat tersimpan permanen ke database.
                    </p>
                </div>
            </div>

            <!-- WhatsApp Card -->
            <div class="bg-white rounded-lg border border-slate-200 p-6 space-y-4 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-md bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.183-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.181-2.589-5.769-5.765-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.573-.187-.981-.342-2.276-.86-3.764-3.214-3.878-3.366-.115-.153-.927-1.233-.927-2.353 0-1.12.581-1.674.792-1.902.21-.228.461-.284.614-.284.153 0 .306.002.438.008.143.006.335-.054.516.38.188.452.643 1.572.7 1.705.058.132.096.286.019.438-.077.153-.115.247-.23.38-.115.131-.242.277-.344.381-.11.112-.228.235-.1.456.128.22.569.938 1.22 1.516.843.748 1.554.981 1.768 1.085.215.104.34.088.465-.054.125-.143.539-.63.684-.847.145-.216.29-.18.485-.107.195.074 1.233.582 1.445.688.212.106.353.159.404.247.051.088.051.511-.093.916z" />
                                <path d="M12 2C6.477 2 2 6.477 2 12c0 1.89.525 3.66 1.438 5.168L2.05 21.95l4.89-1.353C8.406 21.493 10.15 22 12 22c5.523 0 10-4.477 10-10S17.523 2 12 2zm0 18.2c-1.61 0-3.11-.47-4.38-1.28l-.31-.2-3.16.87.85-3.08-.2-.33C3.93 14.93 3.8 13.5 3.8 12c0-4.52 3.68-8.2 8.2-8.2s8.2 3.68 8.2 8.2-3.68 8.2-8.2 8.2z" />
                            </svg>
                        </span>
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Kontak WhatsApp Admin</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Digunakan di tombol pemesanan paket, kartu kontak &amp; ikon WA melayang</p>
                        </div>
                    </div>
                    <a
                        v-if="waPreviewUrl"
                        :href="waPreviewUrl"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-700 text-xs font-bold transition shrink-0"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                        Tes WhatsApp
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Nomor WhatsApp (628xxx / 08xxx) *
                        </label>
                        <input
                            v-model="form.admin_whatsapp_number"
                            type="text"
                            required
                            placeholder="6285714777238"
                            class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10"
                        />
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Label / Nama Tampilan WA
                        </label>
                        <input
                            v-model="form.whatsapp_handle"
                            type="text"
                            placeholder="Direct Admin"
                            class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10"
                        />
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Pesan Otomatis Default WhatsApp
                    </label>
                    <textarea
                        v-model="form.default_whatsapp_message"
                        rows="3"
                        placeholder="Halo Cahaya Production, saya ingin konsultasi paket acara..."
                        class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 resize-none"
                    ></textarea>
                </div>
            </div>

            <!-- Social Media Links & Names -->
            <div class="bg-white rounded-lg border border-slate-200 p-6 space-y-4 shadow-sm">
                <div class="pb-3 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900">Tautan &amp; Nama Media Sosial</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Atur nama akun/username yang tampil di kartu sosmed beserta URL profil resminya</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div
                        v-for="social in socialFields"
                        :key="social.key"
                        class="rounded-md bg-slate-50 border border-slate-200 p-4 space-y-3"
                    >
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-2.5 text-sm font-bold text-slate-900">
                                <span
                                    class="w-8 h-8 rounded-md flex items-center justify-center shrink-0 border"
                                    :class="social.iconWrapClass"
                                >
                                    <!-- Instagram -->
                                    <svg v-if="social.key === 'instagram'" class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.79-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                                    </svg>
                                    <!-- TikTok -->
                                    <svg v-else-if="social.key === 'tiktok'" class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                        <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64c.298-.002.595.042.88.13V9.4a6.33 6.33 0 0 0-1-.08A6.34 6.34 0 0 0 3 15.66a6.34 6.34 0 0 0 10.82 4.47 6.27 6.27 0 0 0 1.96-4.52V8.92a8.28 8.28 0 0 0 4.81 1.53V7a4.88 4.88 0 0 1-1-.31z" />
                                    </svg>
                                    <!-- YouTube -->
                                    <svg v-else-if="social.key === 'youtube'" class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                        <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
                                    </svg>
                                    <!-- Facebook -->
                                    <svg v-else-if="social.key === 'facebook'" class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                                    </svg>
                                </span>
                                {{ social.label }}
                            </span>
                            <a
                                v-if="form[social.urlKey]"
                                :href="form[social.urlKey]"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-white border border-slate-200 hover:border-red-300 hover:text-red-600 text-[11px] font-bold text-slate-600 transition shrink-0"
                                :title="`Buka halaman ${social.label}`"
                            >
                                <span>Kunjungi</span>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                            </a>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">
                                Nama / Username Tampil
                            </label>
                            <input
                                v-model="form[social.handleKey]"
                                type="text"
                                :placeholder="social.handlePlaceholder"
                                class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-red-500 focus:ring-4 focus:ring-red-500/10"
                            />
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">
                                URL Link Profil
                            </label>
                            <input
                                v-model="form[social.urlKey]"
                                type="url"
                                :placeholder="social.urlPlaceholder"
                                class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-xs text-slate-700 outline-none focus:border-red-500 focus:ring-4 focus:ring-red-500/10"
                            />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Business Info -->
            <div class="bg-white rounded-lg border border-slate-200 p-6 space-y-4 shadow-sm">
                <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                    <span class="w-9 h-9 rounded-md bg-slate-100 text-slate-700 border border-slate-200 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Informasi Usaha &amp; Lokasi</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Tampil pada bagian kontak &amp; footer website</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Lokasi Basecamp
                        </label>
                        <input
                            v-model="form.basecamp_location"
                            type="text"
                            placeholder="Bekasi - Cikarang, Jawa Barat"
                            class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-red-500 focus:ring-4 focus:ring-red-500/10"
                        />
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Jam Operasional
                        </label>
                        <input
                            v-model="form.operational_hours"
                            type="text"
                            placeholder="Setiap Hari: 08.00 - 22.00 WIB"
                            class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-red-500 focus:ring-4 focus:ring-red-500/10"
                        />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Teks Spesialisasi Layanan
                        </label>
                        <input
                            v-model="form.specialization_text"
                            type="text"
                            placeholder="Music, Sound, Wedding & Event Organizer"
                            class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-red-500 focus:ring-4 focus:ring-red-500/10"
                        />
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <button
                    type="submit"
                    :disabled="saving"
                    class="inline-flex items-center gap-2 px-6 py-3 rounded-md bg-red-600 hover:bg-red-700 text-sm font-bold text-white shadow-lg shadow-red-600/20 disabled:opacity-60 transition"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                    </svg>
                    {{ saving ? "Menyimpan..." : "Simpan Semua Pengaturan" }}
                </button>
            </div>
        </form>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import axios from "axios";
import { extractErrorMessage } from "../utils";

const emit = defineEmits(["toast"]);

const socialFields = [
    {
        key: "instagram",
        label: "Instagram",
        iconWrapClass: "bg-pink-50 text-pink-600 border-pink-200",
        handleKey: "instagram_handle",
        urlKey: "instagram_url",
        handlePlaceholder: "@cahayaproduction",
        urlPlaceholder: "https://instagram.com/cahayaproduction",
    },
    {
        key: "tiktok",
        label: "TikTok",
        iconWrapClass: "bg-slate-900 text-white border-slate-800",
        handleKey: "tiktok_handle",
        urlKey: "tiktok_url",
        handlePlaceholder: "@cahayaproduction",
        urlPlaceholder: "https://tiktok.com/@cahayaproduction",
    },
    {
        key: "youtube",
        label: "YouTube",
        iconWrapClass: "bg-red-50 text-red-600 border-red-200",
        handleKey: "youtube_handle",
        urlKey: "youtube_url",
        handlePlaceholder: "Cahaya Official",
        urlPlaceholder: "https://youtube.com/@cahayaofficial",
    },
    {
        key: "facebook",
        label: "Facebook",
        iconWrapClass: "bg-blue-50 text-blue-600 border-blue-200",
        handleKey: "facebook_handle",
        urlKey: "facebook_url",
        handlePlaceholder: "Cahaya Production",
        urlPlaceholder: "https://facebook.com/cahayaproduction",
    },
];

const loading = ref(true);
const saving = ref(false);
const hasSocialHandleColumns = ref(true);

const form = ref({
    admin_whatsapp_number: "",
    whatsapp_handle: "",
    default_whatsapp_message: "",
    instagram_handle: "",
    instagram_url: "",
    tiktok_handle: "",
    tiktok_url: "",
    youtube_handle: "",
    youtube_url: "",
    facebook_handle: "",
    facebook_url: "",
    basecamp_location: "",
    operational_hours: "",
    specialization_text: "",
});

const waPreviewUrl = computed(() => {
    let digits = (form.value.admin_whatsapp_number || "").replace(/\D+/g, "");
    if (!digits) return "";
    if (digits.startsWith("0")) digits = "62" + digits.slice(1);
    const text = encodeURIComponent(form.value.default_whatsapp_message || "Halo Cahaya Production!");
    return `https://wa.me/${digits}?text=${text}`;
});

const fetchSettings = async () => {
    try {
        loading.value = true;
        const { data } = await axios.get("/admin-api/settings");
        const s = data.data || {};
        hasSocialHandleColumns.value = data.has_social_handle_columns !== false;
        form.value = {
            admin_whatsapp_number: s.admin_whatsapp_number || "",
            whatsapp_handle: s.whatsapp_handle || "",
            default_whatsapp_message: s.default_whatsapp_message || "",
            instagram_handle: s.instagram_handle || "",
            instagram_url: s.instagram_url || "",
            tiktok_handle: s.tiktok_handle || "",
            tiktok_url: s.tiktok_url || "",
            youtube_handle: s.youtube_handle || "",
            youtube_url: s.youtube_url || "",
            facebook_handle: s.facebook_handle || "",
            facebook_url: s.facebook_url || "",
            basecamp_location: s.basecamp_location || "",
            operational_hours: s.operational_hours || "",
            specialization_text: s.specialization_text || "",
        };
    } catch {
        emit("toast", { type: "error", message: "Gagal memuat pengaturan website." });
    } finally {
        loading.value = false;
    }
};

const saveSettings = async () => {
    try {
        saving.value = true;
        const { data } = await axios.put("/admin-api/settings", form.value);
        hasSocialHandleColumns.value = data.has_social_handle_columns !== false;
        if (data.data?.admin_whatsapp_number) {
            form.value.admin_whatsapp_number = data.data.admin_whatsapp_number;
        }
        emit("toast", {
            type: hasSocialHandleColumns.value ? "success" : "error",
            message: data.message,
        });
    } catch (err) {
        emit("toast", { type: "error", message: extractErrorMessage(err) });
    } finally {
        saving.value = false;
    }
};

onMounted(fetchSettings);
</script>
