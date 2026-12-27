<template>
    <div>
        <div
            @dragover.prevent="isDragging = true"
            @dragleave.prevent="isDragging = false"
            @drop.prevent="handleDrop"
            @click="openFilePicker"
            class="relative group rounded-md border-2 border-dashed transition-all cursor-pointer overflow-hidden"
            :class="[
                isDragging
                    ? 'border-red-500 bg-red-50'
                    : 'border-slate-300 hover:border-red-400 bg-slate-50 hover:bg-slate-100/70',
            ]"
        >
            <input
                ref="fileInput"
                type="file"
                accept="image/*"
                :multiple="multiple"
                class="hidden"
                @change="handleChange"
            />

            <!-- Single preview mode -->
            <template v-if="!multiple && previewUrl">
                <div class="relative aspect-video w-full bg-slate-900">
                    <img
                        :src="previewUrl"
                        alt="Preview gambar"
                        class="w-full h-full object-cover"
                    />
                    <div class="absolute inset-0 bg-slate-950/0 group-hover:bg-slate-950/45 transition-colors flex items-center justify-center">
                        <span class="opacity-0 group-hover:opacity-100 transition-opacity px-4 py-2 rounded-full bg-white text-slate-900 text-xs font-bold shadow-lg">
                            Ganti Foto
                        </span>
                    </div>
                </div>
                <div
                    v-if="selectedMeta"
                    class="px-3.5 py-2 bg-white border-t border-slate-200 flex items-center justify-between gap-2"
                >
                    <span class="text-xs text-slate-600 truncate">
                        {{ selectedMeta.name }} ({{ formatFileSize(selectedMeta.size) }})
                    </span>
                    <button
                        type="button"
                        @click.stop="clearSingle"
                        class="text-xs font-semibold text-red-600 hover:text-red-700 shrink-0"
                    >
                        Batalkan
                    </button>
                </div>
            </template>

            <!-- Empty dropzone / multi mode -->
            <div v-else class="px-6 py-8 text-center">
                <div class="mx-auto w-12 h-12 rounded-md bg-white border border-slate-200 shadow-sm flex items-center justify-center text-slate-500 mb-3 group-hover:text-red-600 group-hover:border-red-200 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <p class="text-sm font-semibold text-slate-800">
                    {{ multiple ? "Seret & lepas banyak foto ke sini" : "Klik atau seret foto ke sini" }}
                </p>
                <p class="text-xs text-slate-500 mt-1">
                    {{ hint || (multiple ? "Format JPG, PNG, WebP â€¢ Maks. 5 MB/foto â€¢ Otomatis dioptimasi ke WebP" : "Format JPG, PNG, WebP â€¢ Maks. 5 MB â€¢ Otomatis dioptimasi ke WebP") }}
                </p>
            </div>
        </div>

        <!-- Multi preview grid -->
        <div v-if="multiple && multiPreviews.length" class="grid grid-cols-3 sm:grid-cols-4 gap-3 mt-3">
            <div
                v-for="(item, idx) in multiPreviews"
                :key="item.id"
                class="relative group rounded-lg overflow-hidden border border-slate-200 bg-slate-100 aspect-square"
            >
                <img :src="item.url" :alt="item.name" class="w-full h-full object-cover" />
                <button
                    type="button"
                    @click.stop="removeMulti(idx)"
                    class="absolute top-1.5 right-1.5 w-6 h-6 rounded-full bg-slate-900/80 hover:bg-red-600 text-white flex items-center justify-center transition"
                    title="Hapus dari daftar unggahan"
                >
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
                <div class="absolute bottom-0 inset-x-0 bg-slate-950/65 px-2 py-1">
                    <p class="text-[10px] text-white truncate">{{ formatFileSize(item.size) }}</p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onUnmounted } from "vue";
import { resolveImageUrl, formatFileSize } from "../utils";

const props = defineProps({
    currentImage: { type: String, default: "" },
    multiple: { type: Boolean, default: false },
    hint: { type: String, default: "" },
});

const emit = defineEmits(["update:file", "update:files"]);

const fileInput = ref(null);
const isDragging = ref(false);
const singleObjectUrl = ref("");
const selectedMeta = ref(null);
const multiFiles = ref([]);
const multiPreviews = ref([]);

const previewUrl = computed(() => {
    if (singleObjectUrl.value) return singleObjectUrl.value;
    if (props.currentImage) return resolveImageUrl(props.currentImage);
    return "";
});

const openFilePicker = () => {
    fileInput.value?.click();
};

const handleChange = (event) => {
    const files = Array.from(event.target.files || []);
    processFiles(files);
    if (fileInput.value) fileInput.value.value = "";
};

const handleDrop = (event) => {
    isDragging.value = false;
    const files = Array.from(event.dataTransfer?.files || []).filter((f) =>
        f.type.startsWith("image/")
    );
    processFiles(files);
};

const processFiles = (files) => {
    if (!files.length) return;

    if (props.multiple) {
        const added = files.slice(0, 20 - multiFiles.value.length);
        added.forEach((file) => {
            multiFiles.value.push(file);
            multiPreviews.value.push({
                id: `${Date.now()}-${Math.random()}`,
                url: URL.createObjectURL(file),
                name: file.name,
                size: file.size,
            });
        });
        emit("update:files", [...multiFiles.value]);
    } else {
        const file = files[0];
        if (singleObjectUrl.value) URL.revokeObjectURL(singleObjectUrl.value);
        singleObjectUrl.value = URL.createObjectURL(file);
        selectedMeta.value = { name: file.name, size: file.size };
        emit("update:file", file);
    }
};

const clearSingle = () => {
    if (singleObjectUrl.value) URL.revokeObjectURL(singleObjectUrl.value);
    singleObjectUrl.value = "";
    selectedMeta.value = null;
    emit("update:file", null);
};

const removeMulti = (index) => {
    const item = multiPreviews.value[index];
    if (item?.url) URL.revokeObjectURL(item.url);
    multiPreviews.value.splice(index, 1);
    multiFiles.value.splice(index, 1);
    emit("update:files", [...multiFiles.value]);
};

onUnmounted(() => {
    if (singleObjectUrl.value) URL.revokeObjectURL(singleObjectUrl.value);
    multiPreviews.value.forEach((item) => {
        if (item.url) URL.revokeObjectURL(item.url);
    });
});
</script>
