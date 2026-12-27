<template>
    <teleport to="body">
        <transition name="modal-fade">
            <div
                v-if="show"
                class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6"
                role="dialog"
                aria-modal="true"
            >
                <div
                    class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm"
                    @click="$emit('close')"
                ></div>

                <div
                    class="relative z-10 w-full bg-white rounded-lg shadow-2xl border border-slate-200 flex flex-col max-h-[90vh] overflow-hidden"
                    :class="sizeClass"
                >
                    <!-- Header -->
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-4 shrink-0">
                        <div class="min-w-0">
                            <h3 class="text-lg font-bold text-slate-900 truncate">{{ title }}</h3>
                            <p v-if="subtitle" class="text-xs text-slate-500 mt-0.5">{{ subtitle }}</p>
                        </div>
                        <button
                            type="button"
                            @click="$emit('close')"
                            class="p-2 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700 transition shrink-0"
                            aria-label="Tutup modal"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- Body -->
                    <div class="px-6 py-5 overflow-y-auto flex-1">
                        <slot></slot>
                    </div>

                    <!-- Footer -->
                    <div
                        v-if="$slots.footer"
                        class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-3 shrink-0"
                    >
                        <slot name="footer"></slot>
                    </div>
                </div>
            </div>
        </transition>
    </teleport>
</template>

<script setup>
import { computed, onMounted, onUnmounted, watch } from "vue";

const props = defineProps({
    show: { type: Boolean, default: false },
    title: { type: String, default: "" },
    subtitle: { type: String, default: "" },
    size: { type: String, default: "lg" },
});

const emit = defineEmits(["close"]);

const sizeClass = computed(() => {
    switch (props.size) {
        case "sm": return "max-w-md";
        case "md": return "max-w-xl";
        case "xl": return "max-w-4xl";
        case "2xl": return "max-w-5xl";
        default: return "max-w-2xl";
    }
});

const handleEsc = (e) => {
    if (e.key === "Escape" && props.show) emit("close");
};

watch(
    () => props.show,
    (val) => {
        document.body.style.overflow = val ? "hidden" : "";
    }
);

onMounted(() => window.addEventListener("keydown", handleEsc));
onUnmounted(() => {
    window.removeEventListener("keydown", handleEsc);
    document.body.style.overflow = "";
});
</script>

<style scoped>
.modal-fade-enter-active,
.modal-fade-leave-active {
    transition: opacity 0.2s ease;
}
.modal-fade-enter-from,
.modal-fade-leave-to {
    opacity: 0;
}
</style>
