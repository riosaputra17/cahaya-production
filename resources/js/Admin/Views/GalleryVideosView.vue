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
                Tambah Video YouTube
            </button>
        </div>

        <div v-if="loading" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            <div v-for="i in 3" :key="i" class="h-64 rounded-lg bg-white border border-slate-200 animate-pulse"></div>
        </div>

        <div v-else-if="items.length === 0" class="bg-white rounded-lg border border-dashed border-slate-300 p-12 text-center">
            <p class="text-base font-bold text-slate-800">Belum ada video YouTube</p>
            <p class="text-sm text-slate-500 mt-1 mb-5">Tempel link video YouTube dokumentasi acara atau wedding Anda.</p>
            <button type="button" @click="openCreate" class="px-4 py-2.5 rounded-md bg-red-600 text-sm font-bold text-white">
                + Tambah Video Pertama
            </button>
        </div>

        <div v-else class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            <div
                v-for="(video, index) in items"
                :key="video.id"
                class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col"
            >
                <a
                    :href="video.youtube_url"
                    target="_blank"
                    rel="noopener"
                    class="relative aspect-video bg-slate-900 overflow-hidden group block"
                >
                    <img
                        v-if="getYouTubeThumbnail(video.youtube_url)"
                        :src="getYouTubeThumbnail(video.youtube_url)"
                        :alt="video.title"
                        loading="lazy"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                    />
                    <div v-else class="w-full h-full flex items-center justify-center text-slate-500 text-xs">
                        Thumbnail tidak tersedia
                    </div>
                    <div class="absolute inset-0 bg-black/25 group-hover:bg-black/40 transition flex items-center justify-center">
                        <span class="w-12 h-12 rounded-full bg-red-600 text-white flex items-center justify-center shadow-lg group-hover:scale-110 transition">
                            <svg class="w-5 h-5 ml-0.5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z" />
                            </svg>
                        </span>
                    </div>
                    <span
                        class="absolute top-3 right-3 px-2.5 py-0.5 rounded-full text-[11px] font-bold"
                        :class="video.is_active ? 'bg-emerald-500 text-white' : 'bg-slate-800/80 text-slate-200'"
                    >
                        {{ video.is_active ? "Tayang" : "Sembunyi" }}
                    </span>
                </a>

                <div class="p-4 flex-1 border-b border-slate-100">
                    <h3 class="text-sm font-bold text-slate-900 line-clamp-2">{{ video.title }}</h3>
                    <p class="text-[11px] text-slate-400 truncate mt-1">{{ video.youtube_url }}</p>
                </div>

                <div class="px-4 py-3 flex items-center justify-between gap-2 bg-slate-50/70">
                    <div class="flex items-center gap-2.5">
                        <OrderButtons
                            :isFirst="index === 0"
                            :isLast="index === items.length - 1"
                            @up="moveItem(index, -1)"
                            @down="moveItem(index, 1)"
                        />
                        <ToggleSwitch :modelValue="!!video.is_active" @update:modelValue="toggleActive(video)" />
                    </div>
                    <div class="flex items-center gap-1.5">
                        <button
                            type="button"
                            @click="openEdit(video)"
                            class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 text-xs font-bold text-slate-700"
                        >
                            Edit
                        </button>
                        <button
                            type="button"
                            @click="confirmDelete(video)"
                            class="px-3 py-1.5 rounded-lg border border-red-200 bg-white hover:bg-red-50 text-xs font-bold text-red-600"
                        >
                            Hapus
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <BaseModal
            :show="modalOpen"
            :title="editingId ? 'Edit Video YouTube' : 'Tambah Video YouTube'"
            size="md"
            @close="modalOpen = false"
        >
            <form id="videoForm" @submit.prevent="saveForm" class="space-y-4">
                <div
                    v-if="liveThumb"
                    class="rounded-md overflow-hidden border border-slate-200 aspect-video bg-slate-900"
                >
                    <img :src="liveThumb" alt="Preview YouTube" class="w-full h-full object-cover" />
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Judul Video *
                    </label>
                    <input
                        v-model="form.title"
                        type="text"
                        required
                        placeholder="Contoh: Highlight Konser Cikarang Festival 2026"
                        class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-red-500"
                    />
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Link YouTube *
                    </label>
                    <input
                        v-model="form.youtube_url"
                        type="url"
                        required
                        placeholder="https://www.youtube.com/watch?v=..."
                        class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-red-500"
                    />
                    <p class="text-[11px] text-slate-500 mt-1">Mendukung link `youtube.com/watch?v=...`, `youtu.be/...`, atau `embed/...`</p>
                </div>
                <ToggleSwitch v-model="form.is_active" label="Tayang di galeri website" />
            </form>

            <template #footer>
                <button
                    type="button"
                    @click="modalOpen = false"
                    class="px-4 py-2 rounded-md border border-slate-300 bg-white text-sm font-semibold text-slate-700"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    form="videoForm"
                    :disabled="saving"
                    class="px-5 py-2 rounded-md bg-red-600 hover:bg-red-700 text-sm font-bold text-white disabled:opacity-60"
                >
                    {{ saving ? "Menyimpan..." : editingId ? "Simpan Perubahan" : "Tambahkan Video" }}
                </button>
            </template>
        </BaseModal>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import axios from "axios";
import BaseModal from "../Components/BaseModal.vue";
import ToggleSwitch from "../Components/ToggleSwitch.vue";
import OrderButtons from "../Components/OrderButtons.vue";
import { getYouTubeThumbnail, extractErrorMessage } from "../utils";

const emit = defineEmits(["toast", "confirm-delete"]);

const loading = ref(true);
const saving = ref(false);
const items = ref([]);
const modalOpen = ref(false);
const editingId = ref(null);
const form = ref({ title: "", youtube_url: "", is_active: true });

const liveThumb = computed(() => getYouTubeThumbnail(form.value.youtube_url));

const fetchItems = async () => {
    try {
        loading.value = true;
        const { data } = await axios.get("/admin-api/gallery-videos");
        items.value = data.data || [];
    } catch {
        emit("toast", { type: "error", message: "Gagal memuat daftar video." });
    } finally {
        loading.value = false;
    }
};

const openCreate = () => {
    editingId.value = null;
    form.value = { title: "", youtube_url: "", is_active: true };
    modalOpen.value = true;
};

const openEdit = (video) => {
    editingId.value = video.id;
    form.value = {
        title: video.title || "",
        youtube_url: video.youtube_url || "",
        is_active: !!video.is_active,
    };
    modalOpen.value = true;
};

const saveForm = async () => {
    try {
        saving.value = true;
        const payload = {
            title: form.value.title,
            youtube_url: form.value.youtube_url,
            is_active: form.value.is_active,
        };
        const { data } = editingId.value
            ? await axios.put(`/admin-api/gallery-videos/${editingId.value}`, payload)
            : await axios.post("/admin-api/gallery-videos", payload);
        emit("toast", { type: "success", message: data.message });
        modalOpen.value = false;
        await fetchItems();
    } catch (err) {
        emit("toast", { type: "error", message: extractErrorMessage(err) });
    } finally {
        saving.value = false;
    }
};

const toggleActive = async (video) => {
    try {
        const { data } = await axios.patch(`/admin-api/gallery-videos/${video.id}/toggle`);
        video.is_active = data.data.is_active;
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
        await axios.post("/admin-api/gallery-videos/reorder", { ids: list.map((i) => i.id) });
        emit("toast", { type: "success", message: "Urutan video diperbarui." });
    } catch {
        emit("toast", { type: "error", message: "Gagal mengubah urutan." });
        await fetchItems();
    }
};

const confirmDelete = (video) => {
    emit("confirm-delete", {
        title: "Hapus Video YouTube?",
        message: `Video "${video.title}" akan dihapus dari galeri.`,
        onConfirm: async () => {
            await axios.delete(`/admin-api/gallery-videos/${video.id}`);
            emit("toast", { type: "success", message: "Video berhasil dihapus." });
            await fetchItems();
        },
    });
};

onMounted(fetchItems);
</script>
