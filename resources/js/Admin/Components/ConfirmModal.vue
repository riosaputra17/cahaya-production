<template>
    <BaseModal :show="show" :title="title" size="sm" @close="$emit('cancel')">
        <div class="flex items-start gap-4">
            <div class="w-11 h-11 rounded-md bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
            </div>
            <p class="text-sm text-slate-600 leading-relaxed pt-1">{{ message }}</p>
        </div>

        <template #footer>
            <button
                type="button"
                @click="$emit('cancel')"
                :disabled="loading"
                class="px-4 py-2 rounded-md border border-slate-300 bg-white text-sm font-semibold text-slate-700 hover:bg-slate-50 transition"
            >
                Batal
            </button>
            <button
                type="button"
                @click="$emit('confirm')"
                :disabled="loading"
                class="px-4 py-2 rounded-md bg-red-600 hover:bg-red-700 text-sm font-bold text-white shadow-sm disabled:opacity-60 transition"
            >
                {{ loading ? "Menghapus..." : confirmText }}
            </button>
        </template>
    </BaseModal>
</template>

<script setup>
import BaseModal from "./BaseModal.vue";

defineProps({
    show: { type: Boolean, default: false },
    title: { type: String, default: "Konfirmasi Hapus" },
    message: { type: String, default: "Data yang dihapus tidak dapat dikembalikan." },
    confirmText: { type: String, default: "Ya, Hapus" },
    loading: { type: Boolean, default: false },
});

defineEmits(["confirm", "cancel"]);
</script>
