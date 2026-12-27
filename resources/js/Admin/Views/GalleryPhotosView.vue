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
                    placeholder="Cari judul foto..."
                    class="rounded-md border border-slate-300 bg-white px-3.5 py-2 text-sm outline-none focus:border-red-500 sm:w-56"
                />
                <button
                    type="button"
                    @click="openUploadModal"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-md bg-red-600 hover:bg-red-700 text-sm font-bold text-white shadow-sm transition shrink-0"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                    </svg>
                    Upload Foto (Bisa Banyak)
                </button>
            </div>
        </div>

        <div v-if="loading" class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4">
            <div v-for="i in 8" :key="i" class="aspect-square rounded-lg bg-white border border-slate-200 animate-pulse"></div>
        </div>

        <div v-else-if="filteredItems.length === 0" class="bg-white rounded-lg border border-dashed border-slate-300 p-12 text-center">
            <p class="text-base font-bold text-slate-800">Belum ada foto di kategori ini</p>
            <p class="text-sm text-slate-500 mt-1 mb-5">Anda bisa mengunggah banyak foto sekaligus dalam satu kali drag &amp; drop.</p>
            <button type="button" @click="openUploadModal" class="px-4 py-2.5 rounded-md bg-red-600 text-sm font-bold text-white">
                + Upload Foto Galeri
            </button>
        </div>

        <div v-else class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4">
            <div
                v-for="photo in filteredItems"
                :key="photo.id"
                class="group bg-white rounded-lg border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col"
            >
                <button
                    type="button"
                    @click="previewPhoto = photo"
                    class="relative aspect-square bg-slate-100 overflow-hidden text-left"
                >
                    <img
                        :src="resolveImageUrl(photo.image_path)"
                        :alt="photo.title"
                        loading="lazy"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                    />
                    <div class="absolute top-2.5 left-2.5 flex items-center gap-1.5">
                        <span class="px-2 py-0.5 rounded-full bg-white/90 text-slate-900 text-[10px] font-bold uppercase tracking-wider shadow-sm">
                            {{ photo.category }}
                        </span>
                    </div>
                    <span
                        v-if="!photo.is_active"
                        class="absolute inset-0 bg-slate-950/55 flex items-center justify-center text-white text-xs font-bold uppercase tracking-wider"
                    >
                        Disembunyikan
                    </span>
                </button>

                <div class="p-3 flex-1 flex flex-col gap-2.5">
                    <p class="text-xs font-bold text-slate-800 line-clamp-1" :title="photo.title">
                        {{ photo.title }}
                    </p>
                    <div class="flex items-center justify-between gap-2 mt-auto">
                        <ToggleSwitch :modelValue="!!photo.is_active" @update:modelValue="toggleActive(photo)" />
                        <div class="flex items-center gap-1">
                            <button
                                type="button"
                                @click="openEdit(photo)"
                                class="p-1.5 rounded-lg border border-slate-200 hover:bg-slate-100 text-slate-600"
                                title="Edit foto"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </button>
                            <button
                                type="button"
                                @click="confirmDelete(photo)"
                                class="p-1.5 rounded-lg border border-red-200 hover:bg-red-50 text-red-600"
                                title="Hapus foto"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Multi Upload Modal -->
        <BaseModal
            :show="uploadModalOpen"
            title="Upload Foto ke Galeri"
            subtitle="Pilih hingga 20 foto sekaligus â€” otomatis dikompresi ke WebP agar website tetap ringan"
            size="lg"
            @close="uploadModalOpen = false"
        >
            <form id="uploadPhotosForm" @submit.prevent="saveUpload" class="space-y-4">
                <ImageDropzone
                    :multiple="true"
                    @update:files="(files) => (uploadForm.files = files)"
                />
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Judul / Label Foto (Opsional)
                        </label>
                        <input
                            v-model="uploadForm.title"
                            type="text"
                            placeholder="Kosongkan untuk pakai nama file"
                            class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-red-500"
                        />
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Kategori *
                        </label>
                        <select
                            v-model="uploadForm.category"
                            required
                            class="w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-red-500"
                        >
                            <option value="Wedding">Wedding</option>
                            <option value="Music">Music</option>
                            <option value="Event">Event</option>
                        </select>
                    </div>
                </div>
                <ToggleSwitch v-model="uploadForm.is_active" label="Langsung tampilkan di galeri website" />
            </form>

            <template #footer>
                <button
                    type="button"
                    @click="uploadModalOpen = false"
                    class="px-4 py-2 rounded-md border border-slate-300 bg-white text-sm font-semibold text-slate-700"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    form="uploadPhotosForm"
                    :disabled="saving || uploadForm.files.length === 0"
                    class="px-5 py-2 rounded-md bg-red-600 hover:bg-red-700 text-sm font-bold text-white disabled:opacity-50"
                >
                    {{ saving ? "Mengunggah..." : `Unggah ${uploadForm.files.length || ""} Foto` }}
                </button>
            </template>
        </BaseModal>

        <!-- Single Edit Modal -->
        <BaseModal
            :show="editModalOpen"
            title="Edit Info Foto Galeri"
            size="md"
            @close="editModalOpen = false"
        >
            <form id="editPhotoForm" @submit.prevent="saveEdit" class="space-y-4">
                <ImageDropzone
                    :currentImage="editForm.current_image"
                    @update:file="(file) => (editForm.image = file)"
                />
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Judul / Deskripsi Foto *
                    </label>
                    <input
                        v-model="editForm.title"
                        type="text"
                        required
                        class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-red-500"
                    />
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Kategori *
                    </label>
                    <select
                        v-model="editForm.category"
                        required
                        class="w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-red-500"
                    >
                        <option value="Wedding">Wedding</option>
                        <option value="Music">Music</option>
                        <option value="Event">Event</option>
                    </select>
                </div>
                <ToggleSwitch v-model="editForm.is_active" label="Tampilkan di galeri website" />
            </form>

            <template #footer>
                <button
                    type="button"
                    @click="editModalOpen = false"
                    class="px-4 py-2 rounded-md border border-slate-300 bg-white text-sm font-semibold text-slate-700"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    form="editPhotoForm"
                    :disabled="saving"
                    class="px-5 py-2 rounded-md bg-red-600 hover:bg-red-700 text-sm font-bold text-white disabled:opacity-60"
                >
                    {{ saving ? "Menyimpan..." : "Simpan Perubahan" }}
                </button>
            </template>
        </BaseModal>

        <!-- Lightbox Preview -->
        <BaseModal
            :show="!!previewPhoto"
            :title="previewPhoto?.title || ''"
            :subtitle="previewPhoto?.category || ''"
            size="xl"
            @close="previewPhoto = null"
        >
            <div v-if="previewPhoto" class="rounded-md overflow-hidden bg-slate-950 flex items-center justify-center">
                <img
                    :src="resolveImageUrl(previewPhoto.image_path)"
                    :alt="previewPhoto.title"
                    class="max-h-[65vh] w-auto object-contain"
                />
            </div>
        </BaseModal>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import axios from "axios";
import BaseModal from "../Components/BaseModal.vue";
import ImageDropzone from "../Components/ImageDropzone.vue";
import ToggleSwitch from "../Components/ToggleSwitch.vue";
import { resolveImageUrl, extractErrorMessage } from "../utils";

const emit = defineEmits(["toast", "confirm-delete"]);

const filterCategories = ["Semua", "Wedding", "Music", "Event"];
const loading = ref(true);
const saving = ref(false);
const items = ref([]);
const selectedCategory = ref("Semua");
const search = ref("");
const uploadModalOpen = ref(false);
const editModalOpen = ref(false);
const previewPhoto = ref(null);
const editingId = ref(null);

const uploadForm = ref({
    title: "",
    category: "Event",
    is_active: true,
    files: [],
});

const editForm = ref({
    title: "",
    category: "Event",
    is_active: true,
    image: null,
    current_image: "",
});

const filteredItems = computed(() => {
    return items.value.filter((p) => {
        const matchCat = selectedCategory.value === "Semua" || p.category === selectedCategory.value;
        const q = search.value.trim().toLowerCase();
        const matchQ = !q || (p.title || "").toLowerCase().includes(q);
        return matchCat && matchQ;
    });
});

const fetchItems = async () => {
    try {
        loading.value = true;
        const { data } = await axios.get("/admin-api/gallery-photos");
        items.value = data.data || [];
    } catch {
        emit("toast", { type: "error", message: "Gagal memuat galeri foto." });
    } finally {
        loading.value = false;
    }
};

const openUploadModal = () => {
    uploadForm.value = { title: "", category: "Event", is_active: true, files: [] };
    uploadModalOpen.value = true;
};

const saveUpload = async () => {
    if (!uploadForm.value.files.length) return;
    try {
        saving.value = true;
        const fd = new FormData();
        fd.append("title", uploadForm.value.title || "");
        fd.append("category", uploadForm.value.category);
        fd.append("is_active", uploadForm.value.is_active ? "1" : "0");
        uploadForm.value.files.forEach((f) => fd.append("images[]", f));

        const { data } = await axios.post("/admin-api/gallery-photos", fd);
        emit("toast", { type: "success", message: data.message });
        uploadModalOpen.value = false;
        await fetchItems();
    } catch (err) {
        emit("toast", { type: "error", message: extractErrorMessage(err) });
    } finally {
        saving.value = false;
    }
};

const openEdit = (photo) => {
    editingId.value = photo.id;
    editForm.value = {
        title: photo.title || "",
        category: photo.category || "Event",
        is_active: !!photo.is_active,
        image: null,
        current_image: photo.image_path || "",
    };
    editModalOpen.value = true;
};

const saveEdit = async () => {
    try {
        saving.value = true;
        const fd = new FormData();
        fd.append("title", editForm.value.title);
        fd.append("category", editForm.value.category);
        fd.append("is_active", editForm.value.is_active ? "1" : "0");
        if (editForm.value.image) fd.append("image", editForm.value.image);

        const { data } = await axios.post(`/admin-api/gallery-photos/${editingId.value}`, fd);
        emit("toast", { type: "success", message: data.message });
        editModalOpen.value = false;
        await fetchItems();
    } catch (err) {
        emit("toast", { type: "error", message: extractErrorMessage(err) });
    } finally {
        saving.value = false;
    }
};

const toggleActive = async (photo) => {
    try {
        const { data } = await axios.patch(`/admin-api/gallery-photos/${photo.id}/toggle`);
        photo.is_active = data.data.is_active;
        emit("toast", { type: "success", message: data.message });
    } catch (err) {
        emit("toast", { type: "error", message: extractErrorMessage(err) });
    }
};

const confirmDelete = (photo) => {
    emit("confirm-delete", {
        title: "Hapus Foto Galeri?",
        message: `Foto "${photo.title}" akan dihapus secara permanen.`,
        onConfirm: async () => {
            await axios.delete(`/admin-api/gallery-photos/${photo.id}`);
            emit("toast", { type: "success", message: "Foto galeri berhasil dihapus." });
            await fetchItems();
        },
    });
};

onMounted(fetchItems);
</script>
