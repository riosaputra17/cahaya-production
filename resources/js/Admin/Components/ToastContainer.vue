<template>
    <div class="fixed bottom-5 right-5 z-[70] flex flex-col gap-2.5 max-w-sm w-full pointer-events-none px-4 sm:px-0">
        <transition-group name="toast">
            <div
                v-for="toast in toasts"
                :key="toast.id"
                class="pointer-events-auto flex items-start gap-3 rounded-md px-4 py-3.5 shadow-xl border text-sm font-medium bg-white"
                :class="toast.type === 'error' ? 'border-red-200 text-red-800' : 'border-emerald-200 text-slate-800'"
            >
                <span
                    class="w-6 h-6 rounded-full flex items-center justify-center shrink-0 mt-0.5"
                    :class="toast.type === 'error' ? 'bg-red-100 text-red-600' : 'bg-emerald-100 text-emerald-600'"
                >
                    <svg v-if="toast.type === 'error'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                    </svg>
                </span>
                <p class="flex-1 leading-snug">{{ toast.message }}</p>
                <button
                    type="button"
                    @click="$emit('dismiss', toast.id)"
                    class="text-slate-400 hover:text-slate-600 shrink-0"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </transition-group>
    </div>
</template>

<script setup>
defineProps({
    toasts: { type: Array, default: () => [] },
});

defineEmits(["dismiss"]);
</script>

<style scoped>
.toast-enter-active,
.toast-leave-active {
    transition: all 0.25s ease;
}
.toast-enter-from,
.toast-leave-to {
    opacity: 0;
    transform: translateY(12px) scale(0.96);
}
</style>
