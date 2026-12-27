<template>
    <div class="space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <input
                v-model="search"
                type="search"
                placeholder="Cari pertanyaan atau jawaban FAQ..."
                class="rounded-md border border-slate-300 bg-white px-3.5 py-2 text-sm outline-none focus:border-red-500 sm:w-80"
            />
            <button
                type="button"
                @click="openCreate"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-md bg-red-600 hover:bg-red-700 text-sm font-bold text-white shadow-sm transition shrink-0"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                </svg>
                Tambah FAQ
            </button>
        </div>

        <div v-if="loading" class="space-y-3">
            <div v-for="i in 4" :key="i" class="h-24 rounded-lg bg-white border border-slate-200 animate-pulse"></div>
        </div>

        <div v-else-if="filteredItems.length === 0" class="bg-white rounded-lg border border-dashed border-slate-300 p-12 text-center">
            <p class="text-base font-bold text-slate-800">Belum ada FAQ</p>
            <p class="text-sm text-slate-500 mt-1 mb-5">Tambahkan pertanyaan yang sering diajukan calon klien.</p>
            <button type="button" @click="openCreate" class="px-4 py-2.5 rounded-md bg-red-600 text-sm font-bold text-white">
                + Tambah FAQ Pertama
            </button>
        </div>

        <div v-else class="space-y-3">
            <div
                v-for="(faq, index) in filteredItems"
                :key="faq.id"
                class="bg-white rounded-lg border border-slate-200 p-5 shadow-sm hover:border-slate-300 transition"
            >
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2 mb-1.5">
                            <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[11px] font-bold">
                                #{{ index + 1 }}
                            </span>
                            <span
                                class="px-2 py-0.5 rounded-full text-[11px] font-bold"
                                :class="faq.is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500'"
                            >
                                {{ faq.is_active ? "Tayang" : "Disembunyikan" }}
                            </span>
                        </div>
                        <h3 class="text-base font-bold text-slate-900">{{ faq.question }}</h3>
                        <p class="text-sm text-slate-600 mt-1.5 leading-relaxed whitespace-pre-line">
                            {{ faq.answer }}
                        </p>
                    </div>
                    <div class="flex sm:flex-col items-center sm:items-end gap-2 shrink-0">
                        <div class="flex items-center gap-2">
                            <OrderButtons
                                v-if="!search.trim()"
                                :isFirst="index === 0"
                                :isLast="index === items.length - 1"
                                @up="moveItem(index, -1)"
                                @down="moveItem(index, 1)"
                            />
                            <ToggleSwitch :modelValue="!!faq.is_active" @update:modelValue="toggleActive(faq)" />
                        </div>
                        <div class="flex items-center gap-1.5">
                            <button
                                type="button"
                                @click="openEdit(faq)"
                                class="px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-100 text-xs font-bold text-slate-700"
                            >
                                Edit
                            </button>
                            <button
                                type="button"
                                @click="confirmDelete(faq)"
                                class="px-3 py-1.5 rounded-lg border border-red-200 hover:bg-red-50 text-xs font-bold text-red-600"
                            >
                                Hapus
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <BaseModal
            :show="modalOpen"
            :title="editingId ? 'Edit FAQ' : 'Tambah Pertanyaan FAQ'"
            size="md"
            @close="modalOpen = false"
        >
            <form id="faqForm" @submit.prevent="saveForm" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Pertanyaan *
                    </label>
                    <input
                        v-model="form.question"
                        type="text"
                        required
                        placeholder="Contoh: Apakah harga sudah termasuk transport?"
                        class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-red-500"
                    />
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Jawaban *
                    </label>
                    <textarea
                        v-model="form.answer"
                        rows="4"
                        required
                        placeholder="Tulis jawaban yang jelas dan ramah untuk calon klien..."
                        class="w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-red-500 resize-y"
                    ></textarea>
                </div>
                <ToggleSwitch v-model="form.is_active" label="Tayang di website" />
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
                    form="faqForm"
                    :disabled="saving"
                    class="px-5 py-2 rounded-md bg-red-600 hover:bg-red-700 text-sm font-bold text-white disabled:opacity-60"
                >
                    {{ saving ? "Menyimpan..." : editingId ? "Simpan Perubahan" : "Tambahkan FAQ" }}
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
import { extractErrorMessage } from "../utils";

const emit = defineEmits(["toast", "confirm-delete"]);

const loading = ref(true);
const saving = ref(false);
const items = ref([]);
const search = ref("");
const modalOpen = ref(false);
const editingId = ref(null);
const form = ref({ question: "", answer: "", is_active: true });

const filteredItems = computed(() => {
    const q = search.value.trim().toLowerCase();
    if (!q) return items.value;
    return items.value.filter(
        (f) =>
            (f.question || "").toLowerCase().includes(q) ||
            (f.answer || "").toLowerCase().includes(q)
    );
});

const fetchItems = async () => {
    try {
        loading.value = true;
        const { data } = await axios.get("/admin-api/faqs");
        items.value = data.data || [];
    } catch {
        emit("toast", { type: "error", message: "Gagal memuat FAQ." });
    } finally {
        loading.value = false;
    }
};

const openCreate = () => {
    editingId.value = null;
    form.value = { question: "", answer: "", is_active: true };
    modalOpen.value = true;
};

const openEdit = (faq) => {
    editingId.value = faq.id;
    form.value = { question: faq.question || "", answer: faq.answer || "", is_active: !!faq.is_active };
    modalOpen.value = true;
};

const saveForm = async () => {
    try {
        saving.value = true;
        const payload = {
            question: form.value.question,
            answer: form.value.answer,
            is_active: form.value.is_active,
        };
        const { data } = editingId.value
            ? await axios.put(`/admin-api/faqs/${editingId.value}`, payload)
            : await axios.post("/admin-api/faqs", payload);
        emit("toast", { type: "success", message: data.message });
        modalOpen.value = false;
        await fetchItems();
    } catch (err) {
        emit("toast", { type: "error", message: extractErrorMessage(err) });
    } finally {
        saving.value = false;
    }
};

const toggleActive = async (faq) => {
    try {
        const { data } = await axios.patch(`/admin-api/faqs/${faq.id}/toggle`);
        faq.is_active = data.data.is_active;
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
        await axios.post("/admin-api/faqs/reorder", { ids: list.map((i) => i.id) });
        emit("toast", { type: "success", message: "Urutan FAQ diperbarui." });
    } catch {
        emit("toast", { type: "error", message: "Gagal mengubah urutan." });
        await fetchItems();
    }
};

const confirmDelete = (faq) => {
    emit("confirm-delete", {
        title: "Hapus Pertanyaan FAQ?",
        message: `"${faq.question}" akan dihapus dari website.`,
        onConfirm: async () => {
            await axios.delete(`/admin-api/faqs/${faq.id}`);
            emit("toast", { type: "success", message: "FAQ berhasil dihapus." });
            await fetchItems();
        },
    });
};

onMounted(fetchItems);
</script>
