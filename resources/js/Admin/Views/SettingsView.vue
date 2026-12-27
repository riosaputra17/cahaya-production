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
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Kontak WhatsApp Admin</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Digunakan di seluruh tombol pemesanan paket, kartu kontak &amp; ikon WA melayang</p>
                    </div>
                    <a
                        v-if="waPreviewUrl"
                        :href="waPreviewUrl"
                        target="_blank"
                        rel="noopener"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-bold transition shrink-0"
                    >
                        Tes Link WhatsApp
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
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
                            class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-emerald-500"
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
                            class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-emerald-500"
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
                        class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-emerald-500 resize-none"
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
                            <span class="inline-flex items-center gap-2 text-sm font-bold text-slate-900">
                                <span
                                    class="w-2.5 h-2.5 rounded-full"
                                    :class="social.dotClass"
                                ></span>
                                {{ social.label }}
                            </span>
                            <a
                                v-if="form[social.urlKey]"
                                :href="form[social.urlKey]"
                                target="_blank"
                                rel="noopener"
                                class="text-[11px] font-semibold text-slate-500 hover:text-red-600 transition"
                            >
                                Buka â†—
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
                                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-red-500"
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
                                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-700 outline-none focus:border-red-500"
                            />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Business Info -->
            <div class="bg-white rounded-lg border border-slate-200 p-6 space-y-4 shadow-sm">
                <div class="pb-3 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900">Informasi Usaha &amp; Lokasi</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Tampil pada bagian kontak &amp; footer website</p>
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
                            class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-red-500"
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
                            class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-red-500"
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
                            class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-red-500"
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
        dotClass: "bg-pink-500",
        handleKey: "instagram_handle",
        urlKey: "instagram_url",
        handlePlaceholder: "@cahayaproduction",
        urlPlaceholder: "https://instagram.com/cahayaproduction",
    },
    {
        key: "tiktok",
        label: "TikTok",
        dotClass: "bg-slate-900",
        handleKey: "tiktok_handle",
        urlKey: "tiktok_url",
        handlePlaceholder: "@cahayaproduction",
        urlPlaceholder: "https://tiktok.com/@cahayaproduction",
    },
    {
        key: "youtube",
        label: "YouTube",
        dotClass: "bg-red-600",
        handleKey: "youtube_handle",
        urlKey: "youtube_url",
        handlePlaceholder: "Cahaya Official",
        urlPlaceholder: "https://youtube.com/@cahayaofficial",
    },
    {
        key: "facebook",
        label: "Facebook",
        dotClass: "bg-blue-600",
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
