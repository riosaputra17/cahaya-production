<template>
    <div class="fixed bottom-6 right-6 z-50 flex items-center group">
        <a
            :href="whatsappUrl"
            target="_blank"
            rel="noopener noreferrer"
            class="flex items-center gap-2.5 px-4 py-3 bg-neutral-950 hover:bg-black text-white border border-neutral-700/80 hover:border-emerald-500 rounded-full shadow-2xl transition-all duration-300 hover:scale-105"
            aria-label="Chat WhatsApp Admin"
        >
            <!-- Pulse Online Dot -->
            <span class="relative flex h-2.5 w-2.5">
                <span
                    class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"
                ></span>
                <span
                    class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"
                ></span>
            </span>

            <!-- WhatsApp Monochrome / Crisp SVG -->
            <svg
                class="w-5 h-5 text-emerald-400 fill-current"
                viewBox="0 0 24 24"
            >
                <path
                    d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.183-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.181-2.589-5.769-5.765-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.573-.187-.981-.342-2.276-.86-3.764-3.214-3.878-3.366-.115-.153-.927-1.233-.927-2.353 0-1.12.581-1.674.792-1.902.21-.228.461-.284.614-.284.153 0 .306.002.438.008.143.006.335-.054.516.38.188.452.643 1.572.7 1.705.058.132.096.286.019.438-.077.153-.115.247-.23.38-.115.131-.242.277-.344.381-.11.112-.228.235-.1.456.128.22.569.938 1.22 1.516.843.748 1.554.981 1.768 1.085.215.104.34.088.465-.054.125-.143.539-.63.684-.847.145-.216.29-.18.485-.107.195.074 1.233.582 1.445.688.212.106.353.159.404.247.051.088.051.511-.093.916z"
                />
                <path
                    d="M12 2C6.477 2 2 6.477 2 12c0 1.89.525 3.66 1.438 5.168L2.05 21.95l4.89-1.353C8.406 21.493 10.15 22 12 22c5.523 0 10-4.477 10-10S17.523 2 12 2zm0 18.2c-1.61 0-3.11-.47-4.38-1.28l-.31-.2-3.16.87.85-3.08-.2-.33C3.93 14.93 3.8 13.5 3.8 12c0-4.52 3.68-8.2 8.2-8.2s8.2 3.68 8.2 8.2-3.68 8.2-8.2 8.2z"
                />
            </svg>

            <!-- Text Label -->
            <span
                class="text-xs font-bold uppercase tracking-wider text-neutral-200 group-hover:text-white"
            >
                Konsultasi WhatsApp
            </span>
        </a>
    </div>
</template>

<script setup>
import { computed } from "vue";
import { useLandingData } from "../../composables/useLandingData";

const { landingData } = useLandingData();

const adminPhoneNumber = computed(() => {
    return landingData.value.settings?.admin_whatsapp_number || "6281234567890";
});

const defaultMessage = computed(() => {
    return (
        landingData.value.settings?.default_whatsapp_message ||
        "Halo Admin Cahaya Production, saya ingin konsultasi mengenai layanan event / musik / wedding."
    );
});

const whatsappUrl = computed(() => {
    return `https://wa.me/${adminPhoneNumber.value}?text=${encodeURIComponent(
        defaultMessage.value,
    )}`;
});
</script>
