<template>
    <div class="space-y-5">
        <div class="flex items-center justify-end">
            <button
                type="button"
                @click="openCreate"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-md bg-red-600 hover:bg-red-700 text-sm font-bold text-white shadow-sm transition shrink-0"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Paket Musik
            </button>
        </div>

        <div v-if="loading" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            <div v-for="i in 3" :key="i" class="h-80 rounded-lg bg-white border border-slate-200 animate-pulse"></div>
        </div>

        <div v-else-if="items.length === 0" class="bg-white rounded-lg border border-dashed border-slate-300 p-12 text-center">
            <p class="text-base font-bold text-slate-800">Belum ada paket musik</p>
            <p class="text-sm text-slate-500 mt-1 mb-5">Tambahkan pricelist hiburan musik seperti Dangdut, Band, atau Organ Tunggal.</p>
            <button type="button" @click="openCreate" class="px-4 py-2.5 rounded-md bg-red-600 text-sm font-bold text-white">
                + Tambah Paket Musik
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
                        :src="resolveImageUrl(pkg.bg_image, '/img/product/PriceList3.webp')"
                        :alt="pkg.name"
                        loading="lazy"
                        class="w-full h-full object-cover"
                    />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/45 to-transparent"></div>

                    <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2">
                        <span
                            v-if="pkg.is_popular"
                            class="px-2.5 py-1 rounded-full bg-amber-400 text-slate-950 text-[10px] font-extrabold uppercase tracking-wider shadow"
                        >
                            Best Seller
                        </span>
                        <span v-else></span>
                        <span
                            class="px-2.5 py-1 rounded-full text-[11px] font-bold"
                            :class="pkg.is_active ? 'bg-emerald-500 text-white' : 'bg-slate-800/80 text-slate-200'"
                        >
                            {{ pkg.is_active ? "Tayang" : "Sembunyi" }}
                        </span>
                    </div>

                    <div class="absolute bottom-3.5 left-4 right-4 text-white">
                        <p v-if="pkg.tier || pkg.scale" class="text-[11px] font-semibold text-red-300 uppercase tracking-wider">
                            {{ [pkg.tier, pkg.scale].filter(Boolean).join(" â€¢ ") }}
                        </p>
                        <h3 class="text-xl font-extrabold leading-tight mt-0.5">{{ pkg.name }}</h3>
                        <p class="text-2xl font-black text-amber-400 mt-1">{{ pkg.price_display }}</p>
                    </div>
                </div>

                <!-- Features preview -->
                <div class="p-4 flex-1 border-b border-slate-100">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">
                        Fasilitas ({{ pkg.features?.length || 0 }} item)
                    </p>
                    <ul v-if="pkg.features?.length" class="space-y-1.5">
                        <li
                            v-for="(feat, fIdx) in pkg.features.slice(0, 4)"
                            :key="fIdx"
                            class="text-xs text-slate-600 flex items-start gap-2"
                        >
                            <span class="w-1.5 h-1.5 rounded-full bg-red-500 mt-1.5 shrink-0"></span>
                            <span class="line-clamp-1">{{ feat.feature_name }}</span>
                        </li>
                        <li v-if="pkg.features.length > 4" class="text-[11px] font-semibold text-slate-400 pl-3.5">
                            +{{ pkg.features.length - 4 }} fasilitas lainnya
                        </li>
                    </ul>
                    <p v-else class="text-xs text-slate-400 italic">Belum ada rincian fasilitas</p>
                </div>

                <!-- Action Bar -->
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

        <!-- Form Modal -->
        <BaseModal
            :show="modalOpen"
            :title="editingId ? 'Edit Paket Musik' : 'Tambah Paket Musik'"
            subtitle="Lengkapi foto poster, harga, dan rincian fasilitas paket"
            size="lg"
            @close="modalOpen = false"
        >
            <form id="musicForm" @submit.prevent="saveForm" class="space-y-4">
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
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Nama Paket *
                        </label>
                        <input
                            v-model="form.name"
                            type="text"
                            required
                            placeholder="Contoh: Dangdut Full Live"
                            class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-red-500 focus:ring-4 focus:ring-red-500/10"
                        />
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Kategori / Tipe
                        </label>
                        <input
                            v-model="form.tier"
                            type="text"
                            placeholder="Contoh: Grand Concert / Live Band"
                            class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-red-500"
                        />
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Skala Acara
                        </label>
                        <input
                            v-model="form.scale"
                            type="text"
                            placeholder="Contoh: Skala Akbar / Menengah"
                            class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-red-500"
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
                            placeholder="Contoh: Rp 30 Juta"
                            class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-red-500"
                        />
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Nominal Angka (Untuk Invoice Nanti)
                        </label>
                        <input
                            v-model.number="form.price"
                            type="number"
                            min="0"
                            step="50000"
                            placeholder="30000000"
                            class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-red-500"
                        />
                    </div>
                </div>

                <!-- Dynamic Features List -->
                <div class="rounded-md bg-slate-50 border border-slate-200 p-4 space-y-3">
                    <div class="flex items-center justify-between">
                        <label class="text-xs font-bold uppercase tracking-wider text-slate-600">
                            Daftar Fasilitas Paket
                        </label>
                        <button
                            type="button"
                            @click="addFeatureRow"
                            class="text-xs font-bold text-red-600 hover:text-red-700"
                        >
                            + Tambah Baris
                        </button>
                    </div>
                    <div class="space-y-2">
                        <div
                            v-for="(_, idx) in form.features"
                            :key="idx"
                            class="flex items-center gap-2"
                        >
                            <input
                                v-model="form.features[idx]"
                                type="text"
                                placeholder="Contoh: Sound System Line Array 20.000 Watt"
                                class="flex-1 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-red-500"
                                @keydown.enter.prevent="addFeatureRow"
                            />
                            <button
                                type="button"
                                @click="removeFeatureRow(idx)"
                                class="p-2 rounded-lg text-slate-400 hover:bg-red-50 hover:text-red-600 transition"
                                title="Hapus fasilitas"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-6 pt-1">
                    <ToggleSwitch v-model="form.is_popular" label="Tandai Best Seller / Populer" color="amber" />
                    <ToggleSwitch v-model="form.is_active" label="Tayang di website" />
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
                    form="musicForm"
                    :disabled="saving"
                    class="px-5 py-2 rounded-md bg-red-600 hover:bg-red-700 text-sm font-bold text-white shadow-sm disabled:opacity-60 transition"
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

const loading = ref(true);
const saving = ref(false);
const items = ref([]);
const modalOpen = ref(false);
const editingId = ref(null);

const defaultForm = () => ({
    name: "",
    tier: "",
    scale: "",
    price: 0,
    price_display: "",
    bg_image: null,
    current_bg_image: "",
    is_popular: false,
    is_active: true,
    features: [""],
});

const form = ref(defaultForm());

const fetchItems = async () => {
    try {
        loading.value = true;
        const { data } = await axios.get("/admin-api/music-packages");
        items.value = data.data || [];
    } catch {
        emit("toast", { type: "error", message: "Gagal memuat paket musik." });
    } finally {
        loading.value = false;
    }
};

const openCreate = () => {
    editingId.value = null;
    form.value = defaultForm();
    modalOpen.value = true;
};

const openEdit = (pkg) => {
    editingId.value = pkg.id;
    form.value = {
        name: pkg.name || "",
        tier: pkg.tier || "",
        scale: pkg.scale || "",
        price: Number(pkg.price) || 0,
        price_display: pkg.price_display || "",
        bg_image: null,
        current_bg_image: pkg.bg_image || "",
        is_popular: !!pkg.is_popular,
        is_active: !!pkg.is_active,
        features: pkg.features?.length ? pkg.features.map((f) => f.feature_name) : [""],
    };
    modalOpen.value = true;
};

const addFeatureRow = () => {
    form.value.features.push("");
};

const removeFeatureRow = (idx) => {
    if (form.value.features.length === 1) {
        form.value.features[0] = "";
        return;
    }
    form.value.features.splice(idx, 1);
};

const saveForm = async () => {
    try {
        saving.value = true;
        const fd = new FormData();
        fd.append("name", form.value.name);
        fd.append("tier", form.value.tier || "");
        fd.append("scale", form.value.scale || "");
        fd.append("price", String(form.value.price || 0));
        fd.append("price_display", form.value.price_display);
        fd.append("is_popular", form.value.is_popular ? "1" : "0");
        fd.append("is_active", form.value.is_active ? "1" : "0");
        fd.append(
            "features",
            JSON.stringify(form.value.features.map((f) => f.trim()).filter(Boolean))
        );
        if (form.value.bg_image) fd.append("bg_image", form.value.bg_image);

        const url = editingId.value
            ? `/admin-api/music-packages/${editingId.value}`
            : "/admin-api/music-packages";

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
        const { data } = await axios.patch(`/admin-api/music-packages/${pkg.id}/toggle`);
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
        await axios.post("/admin-api/music-packages/reorder", { ids: list.map((i) => i.id) });
        emit("toast", { type: "success", message: "Urutan paket musik diperbarui." });
    } catch {
        emit("toast", { type: "error", message: "Gagal mengubah urutan." });
        await fetchItems();
    }
};

const confirmDelete = (pkg) => {
    emit("confirm-delete", {
        title: "Hapus Paket Musik?",
        message: `Paket "${pkg.name}" beserta seluruh daftar fasilitasnya akan dihapus.`,
        onConfirm: async () => {
            await axios.delete(`/admin-api/music-packages/${pkg.id}`);
            emit("toast", { type: "success", message: "Paket musik berhasil dihapus." });
            await fetchItems();
        },
    });
};

onMounted(fetchItems);
</script>
