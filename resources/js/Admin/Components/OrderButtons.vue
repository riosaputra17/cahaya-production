<template>
    <div class="inline-flex items-center rounded-lg border border-slate-200 bg-white overflow-hidden">
        <button
            type="button"
            :disabled="isFirst || disabled"
            @click="$emit('up')"
            title="Geser ke atas"
            class="p-1.5 text-slate-500 hover:bg-slate-100 hover:text-slate-900 disabled:opacity-30 disabled:cursor-not-allowed transition"
        >
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7" />
            </svg>
        </button>
        <div class="w-px h-4 bg-slate-200"></div>
        <button
            type="button"
            :disabled="isLast || disabled"
            @click="$emit('down')"
            title="Geser ke bawah"
            class="p-1.5 text-slate-500 hover:bg-slate-100 hover:text-slate-900 disabled:opacity-30 disabled:cursor-not-allowed transition"
        >
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
            </svg>
        </button>
    </div>
</template>

<script setup>
defineProps({
    isFirst: { type: Boolean, default: false },
    isLast: { type: Boolean, default: false },
    disabled: { type: Boolean, default: false },
});

defineEmits(["up", "down"]);
</script>
