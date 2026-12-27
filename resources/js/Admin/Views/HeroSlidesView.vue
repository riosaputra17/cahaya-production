<template>
    <div class="space-y-5">
        <!-- Toolbar -->
        <div class="flex items-center justify-end">
            <button
                type="button"
                @click="openCreate"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-md bg-red-600 hover:bg-red-700 text-sm font-bold text-white shadow-sm transition shrink-0"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Banner
            </button>
        </div>

        <!-- Skeleton -->
        <div v-if="loading" class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            <div v-for="i in 2" :key="i" class="h-72 rounded-lg bg-white border border-slate-200 animate-pulse"></div>
        </div>

        <!-- Empty -->
        <div v-else-if="items.length === 0" class="bg-white rounded-lg border border-dashed border-slate-300 p-12 text-center">
            <p class="text-base font-bold text-slate-800">Belum ada banner utama</p>
            <p class="text-sm text-slate-500 mt-1 mb-5">Tambahkan foto background dan deskripsi agar halaman depan langsung tampil maksimal.</p>
            <button
                type="button"
                @click="openCreate"
                class="px-4 py-2.5 rounded-md bg-red-600 hover:bg-red-700 text-sm font-bold text-white transition"
            >
                + Tambah Banner Pertama
            </button>
        </div>

        <!-- Visual Cards Grid with Live Mini Preview -->
        <div v-else class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            <div
                v-for="(slide, index) in items"
                :key="slide.id"
                class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col"
            >
                <!-- Mini Preview Hero -->
                <div class="relative aspect-[16/9] bg-slate-900 overflow-hidden">
                    <img
                        :src="resolveImageUrl(slide.bg_image)"
                        :alt="slide.title"
                        loading="lazy"
                        class="w-full h-full object-cover"
                    />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/40 to-black/15"></div>

                    <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2">
                        <span class="px-2.5 py-1 rounded-full bg-black/60 backdrop-blur text-white text-[11px] font-bold">
                            Slide #{{ index + 1 }}
                        </span>
                        <span
                            class="px-2.5 py-1 rounded-full text-[11px] font-bold"
                            :class="slide.is_active ? 'bg-emerald-500 text-white' : 'bg-slate-800/80 text-slate-200'"
                        >
                            {{ slide.is_active ? "Tayang" : "Disembunyikan" }}
                        </span>
                    </div>

                    <div class="absolute bottom-3.5 left-4 right-4 text-white">
                        <h3 class="text-lg font-extrabold leading-tight line-clamp-1 drop-shadow">
                            {{ slide.title }}
                        </h3>
                        <p class="text-xs text-slate-200 mt-1 line-clamp-2">
                            {{ slide.description || "Tanpa deskripsi" }}
                        </p>
                        <div class="flex items-center gap-2 mt-2.5">
                            <span class="px-3 py-1 rounded-full border border-red-500 bg-red-600/80 text-[10px] font-bold uppercase tracking-wider">
                                {{ slide.button1_text || "Layanan Musik" }}
                            </span>
                            <span class="px-3 py-1 rounded-full border border-white/50 bg-white/10 text-[10px] font-bold uppercase tracking-wider">
                                {{ slide.button2_text || "Portofolio Event" }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Action Bar -->
                <div class="px-4 py-3.5 flex items-center justify-between gap-3 bg-white mt-auto">
                    <div class="flex items-center gap-3">
                        <OrderButtons
                            :isFirst="index === 0"
                            :isLast="index === items.length - 1"
                            @up="moveItem(index, -1)"
                            @down="moveItem(index, 1)"
                        />
                        <ToggleSwitch
                            :modelValue="!!slide.is_active"
                            :label="slide.is_active ? 'Tayang' : 'Sembunyi'"
                            @update:modelValue="toggleActive(slide)"
                        />
                    </div>
                    <div class="flex items-center gap-1.5">
                        <button
                            type="button"
                            @click="openEdit(slide)"
                            class="px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-100 text-xs font-bold text-slate-700 transition"
                        >
                            Edit
                        </button>
                        <button
                            type="button"
                            @click="confirmDelete(slide)"
                            class="px-3 py-1.5 rounded-lg border border-red-200 hover:bg-red-50 text-xs font-bold text-red-600 transition"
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
            :title="editingId ? 'Edit Banner Utama' : 'Tambah Banner Utama'"
            subtitle="Perubahan langsung tampil di slider halaman depan website"
            size="lg"
            @close="modalOpen = false"
        >
            <form id="heroForm" @submit.prevent="saveForm" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Foto Background Banner {{ editingId ? "(Kosongkan jika tidak diganti)" : "*" }}
                    </label>
                    <ImageDropzone
                        :currentImage="form.current_bg_image"
                        @update:file="(file) => (form.bg_image = file)"
                    />
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Judul Utama *
                    </label>
                    <input
                        v-model="form.title"
                        type="text"
                        required
                        placeholder="Contoh: Cahaya Production Event & Music"
                        class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm focus:border-red-500 focus:ring-4 focus:ring-red-500/10 outline-none"
                    />
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Deskripsi Singkat
                    </label>
                    <textarea
                        v-model="form.description"
                        rows="3"
                        placeholder="Tulis pesan singkat yang tampil di bawah judul..."
                        class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm focus:border-red-500 focus:ring-4 focus:ring-red-500/10 outline-none resize-none"
                    ></textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                    <div class="rounded-md bg-slate-50 border border-slate-200 p-3.5 space-y-2.5">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Tombol 1 (Merah)</p>
                        <input
                            v-model="form.button1_text"
                            type="text"
                            placeholder="Layanan Musik"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-red-500"
                        />
                        <input
                            v-model="form.button1_link"
                            type="text"
                            placeholder="#music"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-600 outline-none focus:border-red-500"
                        />
                    </div>
                    <div class="rounded-md bg-slate-50 border border-slate-200 p-3.5 space-y-2.5">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Tombol 2 (Putih)</p>
                        <input
                            v-model="form.button2_text"
                            type="text"
                            placeholder="Portofolio Event"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-red-500"
                        />
                        <input
                            v-model="form.button2_link"
                            type="text"
                            placeholder="#event"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-600 outline-none focus:border-red-500"
                        />
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Foto Thumbnail Kecil (Opsional)
                    </label>
                    <ImageDropzone
                        :currentImage="form.current_thumbnail_image"
                        hint="Jika dikosongkan, otomatis memakai foto background utama"
                        @update:file="(file) => (form.thumbnail_image = file)"
                    />
                </div>

                <div class="pt-1">
                    <ToggleSwitch v-model="form.is_active" label="Langsung tayangkan di website" />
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
                    form="heroForm"
                    :disabled="saving"
                    class="px-5 py-2 rounded-md bg-red-600 hover:bg-red-700 text-sm font-bold text-white shadow-sm disabled:opacity-60 transition"
                >
                    {{ saving ? "Menyimpan..." : editingId ? "Simpan Perubahan" : "Tambahkan Banner" }}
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
    title: "",
    description: "",
    button1_text: "Layanan Musik",
    button1_link: "#music",
    button2_text: "Portofolio Event",
    button2_link: "#event",
    bg_image: null,
    thumbnail_image: null,
    current_bg_image: "",
    current_thumbnail_image: "",
    is_active: true,
});

const form = ref(defaultForm());

const fetchItems = async () => {
    try {
        loading.value = true;
        const { data } = await axios.get("/admin-api/hero-slides");
        items.value = data.data || [];
    } catch {
        emit("toast", { type: "error", message: "Gagal memuat data banner utama." });
    } finally {
        loading.value = false;
    }
};

const openCreate = () => {
    editingId.value = null;
    form.value = defaultForm();
    modalOpen.value = true;
};

const openEdit = (slide) => {
    editingId.value = slide.id;
    form.value = {
        title: slide.title || "",
        description: slide.description || "",
        button1_text: slide.button1_text || "Layanan Musik",
        button1_link: slide.button1_link || "#music",
        button2_text: slide.button2_text || "Portofolio Event",
        button2_link: slide.button2_link || "#event",
        bg_image: null,
        thumbnail_image: null,
        current_bg_image: slide.bg_image || "",
        current_thumbnail_image: slide.thumbnail_image || "",
        is_active: !!slide.is_active,
    };
    modalOpen.value = true;
};

const saveForm = async () => {
    if (!editingId.value && !form.value.bg_image) {
        emit("toast", { type: "error", message: "Silakan pilih foto background banner terlebih dahulu." });
        return;
    }

    try {
        saving.value = true;
        const fd = new FormData();
        fd.append("title", form.value.title);
        fd.append("description", form.value.description || "");
        fd.append("button1_text", form.value.button1_text || "");
        fd.append("button1_link", form.value.button1_link || "");
        fd.append("button2_text", form.value.button2_text || "");
        fd.append("button2_link", form.value.button2_link || "");
        fd.append("is_active", form.value.is_active ? "1" : "0");
        if (form.value.bg_image) fd.append("bg_image", form.value.bg_image);
        if (form.value.thumbnail_image) fd.append("thumbnail_image", form.value.thumbnail_image);

        const url = editingId.value
            ? `/admin-api/hero-slides/${editingId.value}`
            : "/admin-api/hero-slides";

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

const toggleActive = async (slide) => {
    try {
        const { data } = await axios.patch(`/admin-api/hero-slides/${slide.id}/toggle`);
        slide.is_active = data.data.is_active;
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
        await axios.post("/admin-api/hero-slides/reorder", { ids: list.map((i) => i.id) });
        emit("toast", { type: "success", message: "Urutan banner diperbarui." });
    } catch {
        emit("toast", { type: "error", message: "Gagal mengubah urutan." });
        await fetchItems();
    }
};

const confirmDelete = (slide) => {
    emit("confirm-delete", {
        title: "Hapus Banner Utama?",
        message: `Banner "${slide.title}" akan dihapus secara permanen dari website.`,
        onConfirm: async () => {
            await axios.delete(`/admin-api/hero-slides/${slide.id}`);
            emit("toast", { type: "success", message: "Banner utama berhasil dihapus." });
            await fetchItems();
        },
    });
};

onMounted(fetchItems);
</script>
