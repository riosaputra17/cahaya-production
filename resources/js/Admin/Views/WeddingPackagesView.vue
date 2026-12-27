<template>
    <div class="space-y-5">
        <div class="flex items-center justify-end">
            <button
                type="button"
                @click="openCreate"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-md bg-amber-600 hover:bg-amber-700 text-sm font-bold text-white shadow-sm transition shrink-0"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Paket Wedding
            </button>
        </div>

        <div v-if="loading" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            <div v-for="i in 3" :key="i" class="h-80 rounded-lg bg-white border border-slate-200 animate-pulse"></div>
        </div>

        <div v-else-if="items.length === 0" class="bg-white rounded-lg border border-dashed border-slate-300 p-12 text-center">
            <p class="text-base font-bold text-slate-800">Belum ada paket wedding</p>
            <p class="text-sm text-slate-500 mt-1 mb-5">Tambahkan paket seperti Silver, Gold, atau Platinum Package.</p>
            <button type="button" @click="openCreate" class="px-4 py-2.5 rounded-md bg-amber-600 text-sm font-bold text-white">
                + Tambah Paket Wedding
            </button>
        </div>

        <div v-else class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            <div
                v-for="(pkg, index) in items"
                :key="pkg.id"
                class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col"
            >
                <div class="relative aspect-[4/3] bg-slate-900 overflow-hidden">
                    <img
                        :src="resolveImageUrl(pkg.bg_image, '/img/product/PriceList_wd2.webp')"
                        :alt="pkg.name"
                        loading="lazy"
                        class="w-full h-full object-cover"
                    />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/45 to-transparent"></div>

                    <div class="absolute top-3 right-3">
                        <span
                            class="px-2.5 py-1 rounded-full text-[11px] font-bold"
                            :class="pkg.is_active ? 'bg-emerald-500 text-white' : 'bg-slate-800/80 text-slate-200'"
                        >
                            {{ pkg.is_active ? "Tayang" : "Sembunyi" }}
                        </span>
                    </div>

                    <div class="absolute bottom-3.5 left-4 right-4 text-white">
                        <h3 class="text-xl font-extrabold uppercase tracking-wide">{{ pkg.name }}</h3>
                        <p class="text-2xl font-black text-amber-400 mt-1">{{ pkg.price_display }}</p>
                    </div>
                </div>

                <!-- Summary & Category Counts -->
                <div class="p-4 flex-1 border-b border-slate-100 space-y-3">
                    <div v-if="pkg.summary_points?.length" class="space-y-1">
                        <p
                            v-for="(pt, idx) in pkg.summary_points.slice(0, 3)"
                            :key="idx"
                            class="text-xs text-slate-600 flex items-center gap-2"
                        >
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 shrink-0"></span>
                            <span class="truncate">{{ pt }}</span>
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-1.5 pt-1">
                        <span
                            v-for="cat in categories"
                            :key="cat.key"
                            class="px-2 py-0.5 rounded-md bg-slate-100 text-[11px] font-semibold text-slate-600"
                        >
                            {{ cat.label }}: {{ countByCategory(pkg, cat.key) }}
                        </span>
                    </div>
                </div>

                <div class="px-4 py-3 flex items-center justify-between gap-2 bg-slate-50/70">
                    <div class="flex items-center gap-2.5">
                        <OrderButtons
                            :isFirst="index === 0"
                            :isLast="index === items.length - 1"
                            @up="moveItem(index, -1)"
                            @down="moveItem(index, 1)"
                        />
                        <ToggleSwitch
                            :modelValue="!!pkg.is_active"
                            @update:modelValue="toggleActive(pkg)"
                        />
                    </div>
                    <div class="flex items-center gap-1.5">
                        <button
                            type="button"
                            @click="openEdit(pkg)"
                            class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 text-xs font-bold text-slate-700 transition"
                        >
                            Edit
                        </button>
                        <button
                            type="button"
                            @click="confirmDelete(pkg)"
                            class="px-3 py-1.5 rounded-lg border border-red-200 bg-white hover:bg-red-50 text-xs font-bold text-red-600 transition"
                        >
                            Hapus
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit/Create Modal with Tabs -->
        <BaseModal
            :show="modalOpen"
            :title="editingId ? 'Edit Paket Wedding' : 'Tambah Paket Wedding'"
            subtitle="Atur foto, ringkasan kartu depan, dan rincian per kategori layanan"
            size="xl"
            @close="modalOpen = false"
        >
            <!-- Tabs -->
            <div class="flex flex-wrap gap-1.5 p-1 rounded-md bg-slate-100 mb-5">
                <button
                    type="button"
                    @click="activeTab = 'info'"
                    class="px-3.5 py-2 rounded-lg text-xs font-bold transition"
                    :class="activeTab === 'info' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                >
                    Info &amp; Ringkasan
                </button>
                <button
                    v-for="cat in categories"
                    :key="cat.key"
                    type="button"
                    @click="activeTab = cat.key"
                    class="px-3.5 py-2 rounded-lg text-xs font-bold transition"
                    :class="activeTab === cat.key ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                >
                    {{ cat.label }} ({{ form.items[cat.key].filter(Boolean).length }})
                </button>
            </div>

            <form id="weddingForm" @submit.prevent="saveForm" class="space-y-4">
                <!-- Info Tab -->
                <div v-show="activeTab === 'info'" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Foto Poster Paket
                        </label>
                        <ImageDropzone
                            :currentImage="form.current_bg_image"
                            @update:file="(file) => (form.bg_image = file)"
                        />
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                Nama Paket *
                            </label>
                            <input
                                v-model="form.name"
                                type="text"
                                required
                                placeholder="Contoh: Gold Package"
                                class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-amber-500"
                            />
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                Teks Harga Tayang *
                            </label>
                            <input
                                v-model="form.price_display"
                                type="text"
                                required
                                placeholder="Contoh: Rp 35 Juta"
                                class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-amber-500"
                            />
                        </div>
                    </div>

                    <div class="rounded-md bg-slate-50 border border-slate-200 p-4 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <label class="text-xs font-bold uppercase tracking-wider text-slate-600">
                                Poin Ringkasan di Kartu Depan
                            </label>
                            <button
                                type="button"
                                @click="form.summary_points.push('')"
                                class="text-xs font-bold text-amber-700 hover:text-amber-800"
                            >
                                + Tambah Poin
                            </button>
                        </div>
                        <div
                            v-for="(_, idx) in form.summary_points"
                            :key="idx"
                            class="flex items-center gap-2"
                        >
                            <input
                                v-model="form.summary_points[idx]"
                                type="text"
                                placeholder="Contoh: Rias Pengantin + 2 Pasang Orang Tua"
                                class="flex-1 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-amber-500"
                                @keydown.enter.prevent="form.summary_points.push('')"
                            />
                            <button
                                type="button"
                                @click="removeSummary(idx)"
                                class="p-2 rounded-lg text-slate-400 hover:bg-red-50 hover:text-red-600"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <ToggleSwitch v-model="form.is_active" label="Tayang di website" />
                </div>

                <!-- Category Item Tabs -->
                <div
                    v-for="cat in categories"
                    :key="cat.key"
                    v-show="activeTab === cat.key"
                    class="rounded-md bg-slate-50 border border-slate-200 p-4 space-y-3"
                >
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-bold text-slate-800">Rincian {{ cat.label }}</p>
                            <p class="text-xs text-slate-500">Tekan Enter untuk menambah baris berikutnya dengan cepat.</p>
                        </div>
                        <button
                            type="button"
                            @click="form.items[cat.key].push('')"
                            class="px-3 py-1.5 rounded-lg bg-white border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-100"
                        >
                            + Tambah Item
                        </button>
                    </div>
                    <div class="space-y-2">
                        <div
                            v-for="(_, idx) in form.items[cat.key]"
                            :key="idx"
                            class="flex items-center gap-2"
                        >
                            <input
                                v-model="form.items[cat.key][idx]"
                                type="text"
                                :placeholder="cat.placeholder"
                                class="flex-1 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-amber-500"
                                @keydown.enter.prevent="form.items[cat.key].push('')"
                            />
                            <button
                                type="button"
                                @click="removeCategoryItem(cat.key, idx)"
                                class="p-2 rounded-lg text-slate-400 hover:bg-red-50 hover:text-red-600"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </form>

            <template #footer>
                <button
                    type="button"
                    @click="modalOpen = false"
                    class="px-4 py-2 rounded-md border border-slate-300 bg-white text-sm font-semibold text-slate-700 hover:bg-slate-50 transition"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    form="weddingForm"
                    :disabled="saving"
                    class="px-5 py-2 rounded-md bg-amber-600 hover:bg-amber-700 text-sm font-bold text-white shadow-sm disabled:opacity-60 transition"
                >
                    {{ saving ? "Menyimpan..." : editingId ? "Simpan Perubahan" : "Tambahkan Paket" }}
                </button>
            </template>
        </BaseModal>
    </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import axios from "axios";
import BaseModal from "../Components/BaseModal.vue";
import ImageDropzone from "../Components/ImageDropzone.vue";
import ToggleSwitch from "../Components/ToggleSwitch.vue";
import OrderButtons from "../Components/OrderButtons.vue";
import { resolveImageUrl, extractErrorMessage } from "../utils";

const emit = defineEmits(["toast", "confirm-delete"]);

const categories = [
    { key: "makeUp", label: "Make Up", placeholder: "Contoh: Make Up Pengantin Akad & Resepsi" },
    { key: "dekorasi", label: "Dekorasi", placeholder: "Contoh: Pelaminan 6 Meter Full Bunga Segar" },
    { key: "tenda", label: "Tenda", placeholder: "Contoh: Tenda Dekorasi Serut 100 m2" },
    { key: "dokumentasi", label: "Dokumentasi", placeholder: "Contoh: Foto & Video Cinematic 1 Album Kolase" },
];

const loading = ref(true);
const saving = ref(false);
const items = ref([]);
const modalOpen = ref(false);
const editingId = ref(null);
const activeTab = ref("info");

const defaultForm = () => ({
    name: "",
    price_display: "",
    bg_image: null,
    current_bg_image: "",
    is_active: true,
    summary_points: [""],
    items: {
        makeUp: [""],
        dekorasi: [""],
        tenda: [""],
        dokumentasi: [""],
    },
});

const form = ref(defaultForm());

const countByCategory = (pkg, key) =>
    (pkg.items || []).filter((i) => i.category === key).length;

const fetchItems = async () => {
    try {
        loading.value = true;
        const { data } = await axios.get("/admin-api/wedding-packages");
        items.value = data.data || [];
    } catch {
        emit("toast", { type: "error", message: "Gagal memuat paket wedding." });
    } finally {
        loading.value = false;
    }
};

const openCreate = () => {
    editingId.value = null;
    activeTab.value = "info";
    form.value = defaultForm();
    modalOpen.value = true;
};

const openEdit = (pkg) => {
    editingId.value = pkg.id;
    activeTab.value = "info";
    const grouped = { makeUp: [], dekorasi: [], tenda: [], dokumentasi: [] };
    (pkg.items || []).forEach((item) => {
        if (grouped[item.category]) grouped[item.category].push(item.item_name);
    });
    Object.keys(grouped).forEach((k) => {
        if (grouped[k].length === 0) grouped[k] = [""];
    });

    form.value = {
        name: pkg.name || "",
        price_display: pkg.price_display || "",
        bg_image: null,
        current_bg_image: pkg.bg_image || "",
        is_active: !!pkg.is_active,
        summary_points: pkg.summary_points?.length ? [...pkg.summary_points] : [""],
        items: grouped,
    };
    modalOpen.value = true;
};

const removeSummary = (idx) => {
    if (form.value.summary_points.length === 1) {
        form.value.summary_points[0] = "";
        return;
    }
    form.value.summary_points.splice(idx, 1);
};

const removeCategoryItem = (key, idx) => {
    if (form.value.items[key].length === 1) {
        form.value.items[key][0] = "";
        return;
    }
    form.value.items[key].splice(idx, 1);
};

const saveForm = async () => {
    try {
        saving.value = true;
        const fd = new FormData();
        fd.append("name", form.value.name);
        fd.append("price_display", form.value.price_display);
        fd.append("is_active", form.value.is_active ? "1" : "0");
        fd.append(
            "summary_points",
            JSON.stringify(form.value.summary_points.map((p) => p.trim()).filter(Boolean))
        );

        const flatItems = [];
        categories.forEach((cat) => {
            form.value.items[cat.key]
                .map((s) => s.trim())
                .filter(Boolean)
                .forEach((itemName) => {
                    flatItems.push({ category: cat.key, item_name: itemName });
                });
        });
        fd.append("items", JSON.stringify(flatItems));
        if (form.value.bg_image) fd.append("bg_image", form.value.bg_image);

        const url = editingId.value
            ? `/admin-api/wedding-packages/${editingId.value}`
            : "/admin-api/wedding-packages";

        const { data } = await axios.post(url, fd);
        emit("toast", { type: "success", message: data.message });
        modalOpen.value = false;
        await fetchItems();
    } catch (err) {
        emit("toast", { type: "error", message: extractErrorMessage(err) });
    } finally {
        saving.value = false;
    }
};

const toggleActive = async (pkg) => {
    try {
        const { data } = await axios.patch(`/admin-api/wedding-packages/${pkg.id}/toggle`);
        pkg.is_active = data.data.is_active;
        emit("toast", { type: "success", message: data.message });
    } catch (err) {
        emit("toast", { type: "error", message: extractErrorMessage(err) });
    }
};

const moveItem = async (index, delta) => {
    const target = index + delta;
    if (target < 0 || target >= items.value.length) return;
    const list = [...items.value];
    const [moved] = list.splice(index, 1);
    list.splice(target, 0, moved);
    items.value = list;
    try {
        await axios.post("/admin-api/wedding-packages/reorder", { ids: list.map((i) => i.id) });
        emit("toast", { type: "success", message: "Urutan paket wedding diperbarui." });
    } catch {
        emit("toast", { type: "error", message: "Gagal mengubah urutan." });
        await fetchItems();
    }
};

const confirmDelete = (pkg) => {
    emit("confirm-delete", {
        title: "Hapus Paket Wedding?",
        message: `Paket "${pkg.name}" beserta seluruh rincian kategorinya akan dihapus.`,
        onConfirm: async () => {
            await axios.delete(`/admin-api/wedding-packages/${pkg.id}`);
            emit("toast", { type: "success", message: "Paket wedding berhasil dihapus." });
            await fetchItems();
        },
    });
};

onMounted(fetchItems);
</script>
