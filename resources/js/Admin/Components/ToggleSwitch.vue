<template>
    <button
        type="button"
        role="switch"
        :aria-checked="modelValue"
        :disabled="disabled"
        @click="$emit('update:modelValue', !modelValue)"
        class="inline-flex items-center gap-2 focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed group"
    >
        <span
            class="relative inline-flex h-5 w-9 shrink-0 rounded-full transition-colors duration-200 ease-in-out"
            :class="modelValue ? activeColorClass : 'bg-slate-300'"
        >
            <span
                class="pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out mt-0.5"
                :class="modelValue ? 'translate-x-4 ml-0.5' : 'translate-x-0.5'"
            ></span>
        </span>
        <span
            v-if="label"
            class="text-xs font-semibold transition-colors"
            :class="modelValue ? 'text-slate-800' : 'text-slate-500'"
        >
            {{ label }}
        </span>
    </button>
</template>

<script setup>
import { computed } from "vue";

const props = defineProps({
    modelValue: { type: Boolean, default: false },
    label: { type: String, default: "" },
    color: { type: String, default: "emerald" },
    disabled: { type: Boolean, default: false },
});

defineEmits(["update:modelValue"]);

const activeColorClass = computed(() => {
    if (props.color === "red") return "bg-red-600";
    if (props.color === "amber") return "bg-amber-500";
    return "bg-emerald-500";
});
</script>
