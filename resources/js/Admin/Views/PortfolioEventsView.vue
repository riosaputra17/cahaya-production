<template>
    <div class="space-y-5">
        <!-- Toolbar -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <button
                    v-for="cat in filterCategories"
                    :key="cat"
                    type="button"
                    @click="selectedCategory = cat"
                    class="px-3.5 py-1.5 rounded-full text-xs font-bold border transition"
                    :class="selectedCategory === cat ? 'bg-slate-900 border-slate-900 text-white' : 'bg-white border-slate-200 text-slate-600 hover:border-slate-300'"
                >
                    {{ cat }}
                </button>
            </div>
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                <input
                    v-model="search"
                    type="search"
                    placeholder="Cari nama event atau lokasi..."
                    class="rounded-md border border-slate-300 bg-white px-3.5 py-2 text-sm outline-none focus:border-red-500 sm:w-64"
                />
                <button
                    type="button"
                    @click="openCreate"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-md bg-red-600 hover:bg-red-700 text-sm font-bold text-white shadow-sm transition shrink-0"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Event
                </button>
            </div>
        </div>

        <div v-if="loading" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            <div v-for="i in 3" :key="i" class="h-72 rounded-lg bg-white border border-slate-200 animate-pulse"></div>
        </div>

        <div v-else-if="filteredItems.length === 0" class="bg-white rounded-lg border border-dashed border-slate-300 p-12 text-center">
            <p class="text-base font-bold text-slate-800">Tidak ada portofolio event ditemukan</p>
            <p class="text-sm text-slate-500 mt-1 mb-5">Coba ubah filter atau tambahkan dokumentasi event terbaru Anda.</p>
            <button type="button" @click="openCreate" class="px-4 py-2.5 rounded-md bg-red-600 text-sm font-bold text-white">
                + Tambah Event
            </button>
        </div>

        <div v-else class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            <div
                v-for="(ev, index) in filteredItems"
                :key="ev.id"
                class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col"
            >
                <div class="relative aspect-[16/10] bg-slate-900 overflow-hidden">
                    <img
                        :src="resolveImageUrl(ev.image)"
                        :alt="ev.title"
                        loading="lazy"
                        class="w-full h-full object-cover"
                    />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-transparent to-transparent"></div>
                    <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2">
                        <span class="px-2.5 py-1 rounded-full bg-white/90 text-slate-900 text-[10px] font-bold uppercase tracking-wider">
                            {{ ev.category }}
                        </span>
                        <span
                            class="px-2.5 py-1 rounded-full text-[11px] font-bold"
                            :class="ev.is_active ? 'bg-emerald-500 text-white' : 'bg-slate-800/80 text-slate-200'"
                        >
                            {{ ev.is_active ? "Tayang" : "Sembunyi" }}
                        </span>
                    </div>
                    <span class="absolute bottom-2.5 left-3 px-2.5 py-0.5 rounded-md bg-black/60 text-emerald-300 text-[11px] font-semibold">
                        {{ ev.status || "Sukses Terlaksana" }}
                    </span>
                </div>

                <div class="p-4 flex-1 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900 line-clamp-2">{{ ev.title }}</h3>
                    <div class="mt-2.5 space-y-1 text-xs text-slate-500">
                        <p class="flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span class="truncate">{{ ev.location }}</span>
                        </p>
                        <p class="flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span>{{ formatDate(ev.event_date) }}</span>
                        </p>
                    </div>
                </div>

                <div class="px-4 py-3 flex items-center justify-between gap-2 bg-slate-50/70">
                    <div class="flex items-center gap-2.5">
                        <OrderButtons
                            v-if="!isFiltered"
                            :isFirst="index === 0"
                            :isLast="index === items.length - 1"
                            @up="moveItem(index, -1)"
                            @down="moveItem(index, 1)"
                        />
                        <ToggleSwitch :modelValue="!!ev.is_active" @update:modelValue="toggleActive(ev)" />
                    </div>
                    <div class="flex items-center gap-1.5">
                        <button
                            type="button"
                            @click="openEdit(ev)"
                            class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 text-xs font-bold text-slate-700"
                        >
                            Edit
                        </button>
                        <button
                            type="button"
                            @click="confirmDelete(ev)"
                            class="px-3 py-1.5 rounded-lg border border-red-200 bg-white hover:bg-red-50 text-xs font-bold text-red-600"
                        >
                            Hapus
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <BaseModal
            :show="modalOpen"
            :title="editingId ? 'Edit Portofolio Event' : 'Tambah Portofolio Event'"
            subtitle="Tampilkan pengalaman acara terbaik Cahaya Production"
            size="lg"
            @close="modalOpen = false"
        >
            <form id="eventForm" @submit.prevent="saveForm" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Foto Dokumentasi Event {{ editingId ? "(Kosongkan jika tidak diganti)" : "*" }}
                    </label>
                    <ImageDropzone
                        :currentImage="form.current_image"
                        @update:file="(file) => (form.image = file)"
                    />
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Nama / Judul Event *
                    </label>
                    <input
                        v-model="form.title"
                        type="text"
                        required
                        placeholder="Contoh: Family Gathering PT. Shindengen Indonesia"
                        class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-red-500"
                    />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Kategori Event *
                        </label>
                        <select
                            v-model="form.category"
                            required
                            class="w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-red-500"
                        >
                            <option value="Corporate">Corporate</option>
                            <option value="Konser & Festival">Konser &amp; Festival</option>
                            <option value="Pensi">Pensi</option>
                            <option value="Private Party">Private Party</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Status Pelaksanaan
                        </label>
                        <input
                            v-model="form.status"
                            type="text"
                            placeholder="Sukses Terlaksana"
                            class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-red-500"
                        />
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Lokasi Acara *
                        </label>
                        <input
                            v-model="form.location"
                            type="text"
                            required
                            placeholder="Contoh: Cikarang, Bekasi"
                            class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-red-500"
                        />
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Tanggal Acara
                        </label>
                        <input
                            v-model="form.event_date"
                            type="date"
                            class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-red-500"
                        />
                    </div>
                </div>

                <ToggleSwitch v-model="form.is_active" label="Tayang di website" />
            </form>

            <template #footer>
                <button
                    type="button"
                    @click="modalOpen = false"
                    class="px-4 py-2 rounded-md border border-slate-300 bg-white text-sm font-semibold text-slate-700 hover:bg-slate-50"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    form="eventForm"
                    :disabled="saving"
                    class="px-5 py-2 rounded-md bg-red-600 hover:bg-red-700 text-sm font-bold text-white shadow-sm disabled:opacity-60"
                >
                    {{ saving ? "Menyimpan..." : editingId ? "Simpan Perubahan" : "Tambahkan Event" }}
                </button>
            </template>
        </BaseModal>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import axios from "axios";
import BaseModal from "../Components/BaseModal.vue";
import ImageDropzone from "../Components/ImageDropzone.vue";
import ToggleSwitch from "../Components/ToggleSwitch.vue";
import OrderButtons from "../Components/OrderButtons.vue";
import { resolveImageUrl, formatDate, formatDateInput, extractErrorMessage } from "../utils";

const emit = defineEmits(["toast", "confirm-delete"]);

const filterCategories = ["Semua", "Corporate", "Konser & Festival", "Pensi", "Private Party"];
const loading = ref(true);
const saving = ref(false);
const items = ref([]);
const selectedCategory = ref("Semua");
const search = ref("");
const modalOpen = ref(false);
const editingId = ref(null);

const defaultForm = () => ({
    title: "",
    category: "Corporate",
    status: "Sukses Terlaksana",
    location: "",
    event_date: "",
    image: null,
    current_image: "",
    is_active: true,
});

const form = ref(defaultForm());

const isFiltered = computed(() => selectedCategory.value !== "Semua" || search.value.trim() !== "");

const filteredItems = computed(() => {
    return items.value.filter((ev) => {
        const matchCat = selectedCategory.value === "Semua" || ev.category === selectedCategory.value;
        const q = search.value.trim().toLowerCase();
        const matchQ =
            !q ||
            (ev.title || "").toLowerCase().includes(q) ||
            (ev.location || "").toLowerCase().includes(q);
        return matchCat && matchQ;
    });
});

const fetchItems = async () => {
    try {
        loading.value = true;
        const { data } = await axios.get("/admin-api/portfolio-events");
        items.value = data.data || [];
    } catch {
        emit("toast", { type: "error", message: "Gagal memuat portofolio event." });
    } finally {
        loading.value = false;
    }
};

const openCreate = () => {
    editingId.value = null;
    form.value = defaultForm();
    modalOpen.value = true;
};

const openEdit = (ev) => {
    editingId.value = ev.id;
    form.value = {
        title: ev.title || "",
        category: ev.category || "Corporate",
        status: ev.status || "Sukses Terlaksana",
        location: ev.location || "",
        event_date: formatDateInput(ev.event_date),
        image: null,
        current_image: ev.image || "",
        is_active: !!ev.is_active,
    };
    modalOpen.value = true;
};

const saveForm = async () => {
    if (!editingId.value && !form.value.image) {
        emit("toast", { type: "error", message: "Silakan pilih foto event terlebih dahulu." });
        return;
    }

    try {
        saving.value = true;
        const fd = new FormData();
        fd.append("title", form.value.title);
        fd.append("category", form.value.category);
        fd.append("status", form.value.status || "Sukses Terlaksana");
        fd.append("location", form.value.location);
        fd.append("event_date", form.value.event_date || "");
        fd.append("is_active", form.value.is_active ? "1" : "0");
        if (form.value.image) fd.append("image", form.value.image);

        const url = editingId.value
            ? `/admin-api/portfolio-events/${editingId.value}`
            : "/admin-api/portfolio-events";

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

const toggleActive = async (ev) => {
    try {
        const { data } = await axios.patch(`/admin-api/portfolio-events/${ev.id}/toggle`);
        ev.is_active = data.data.is_active;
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
        await axios.post("/admin-api/portfolio-events/reorder", { ids: list.map((i) => i.id) });
        emit("toast", { type: "success", message: "Urutan portofolio diperbarui." });
    } catch {
        emit("toast", { type: "error", message: "Gagal mengubah urutan." });
        await fetchItems();
    }
};

const confirmDelete = (ev) => {
    emit("confirm-delete", {
        title: "Hapus Portofolio Event?",
        message: `Event "${ev.title}" akan dihapus dari daftar portofolio.`,
        onConfirm: async () => {
            await axios.delete(`/admin-api/portfolio-events/${ev.id}`);
            emit("toast", { type: "success", message: "Portofolio event berhasil dihapus." });
            await fetchItems();
        },
    });
};

onMounted(fetchItems);
</script>
