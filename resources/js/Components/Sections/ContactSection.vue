<template>
    <section
        id="contact"
        class="py-24 bg-black relative border-t border-neutral-800 text-white"
    >
        <div class="max-w-7xl mx-auto px-4 md:px-8">
            <!-- HEADER (Gibson Minimalist Style) -->
            <div class="text-center max-w-2xl mx-auto mb-16">
                <span
                    class="text-xs font-bold tracking-[0.3em] uppercase text-red-600 mb-3 inline-block"
                >
                    Get In Touch
                </span>
                <h2
                    class="text-3xl md:text-5xl font-black uppercase tracking-tight text-white mb-4"
                >
                    Connect With
                    <span class="text-white">Cahaya</span>
                    <span class="text-red-600">.</span>
                </h2>
                <div class="w-12 h-[2px] bg-red-600 mx-auto mb-6"></div>
                <p
                    class="text-neutral-400 text-sm md:text-base leading-relaxed tracking-wide font-light"
                >
                    Konsultasikan kebutuhan hiburan panggung, sound system,
                    paket wedding, hingga event organizer berskala besar bersama
                    spesialis kami.
                </p>
            </div>

            <!-- DIRECT WHATSAPP ADMIN (Gibson "Talk to an Expert" Style) -->
            <div class="max-w-4xl mx-auto mb-16">
                <div
                    class="border border-neutral-800 bg-neutral-950 p-8 md:p-10 flex flex-col md:flex-row items-center justify-between gap-8"
                >
                    <div class="text-center md:text-left">
                        <div
                            class="flex items-center justify-center md:justify-start gap-2 mb-2"
                        >
                            <span class="w-2 h-2 rounded-full bg-red-600"></span>
                            <span
                                class="text-[11px] font-bold tracking-[0.2em] uppercase text-neutral-400"
                            >
                                Direct Consultation
                            </span>
                        </div>
                        <h3
                            class="text-xl md:text-2xl font-black uppercase tracking-wider text-white mb-2"
                        >
                            Bicara Langsung Dengan Admin
                        </h3>
                        <p
                            class="text-neutral-400 text-xs md:text-sm max-w-md font-light leading-relaxed"
                        >
                            Hubungi tim produksi kami melalui WhatsApp untuk
                            penawaran kustom, cek ketersediaan tanggal, dan
                            detail teknis acara.
                        </p>
                    </div>

                    <a
                        :href="whatsappUrl"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="flex-shrink-0 group inline-flex items-center gap-3 px-8 py-4 bg-white text-black font-bold uppercase tracking-[0.15em] text-xs hover:bg-red-600 hover:text-white transition-colors duration-300"
                    >
                        <!-- WhatsApp Monochrome Icon -->
                        <svg
                            class="w-4 h-4 fill-current"
                            viewBox="0 0 24 24"
                        >
                            <path
                                d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.183-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.181-2.589-5.769-5.765-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.573-.187-.981-.342-2.276-.86-3.764-3.214-3.878-3.366-.115-.153-.927-1.233-.927-2.353 0-1.12.581-1.674.792-1.902.21-.228.461-.284.614-.284.153 0 .306.002.438.008.143.006.335-.054.516.38.188.452.643 1.572.7 1.705.058.132.096.286.019.438-.077.153-.115.247-.23.38-.115.131-.242.277-.344.381-.11.112-.228.235-.1.456.128.22.569.938 1.22 1.516.843.748 1.554.981 1.768 1.085.215.104.34.088.465-.054.125-.143.539-.63.684-.847.145-.216.29-.18.485-.107.195.074 1.233.582 1.445.688.212.106.353.159.404.247.051.088.051.511-.093.916z"
                            />
                            <path
                                d="M12 2C6.477 2 2 6.477 2 12c0 1.89.525 3.66 1.438 5.168L2.05 21.95l4.89-1.353C8.406 21.493 10.15 22 12 22c5.523 0 10-4.477 10-10S17.523 2 12 2zm0 18.2c-1.61 0-3.11-.47-4.38-1.28l-.31-.2-3.16.87.85-3.08-.2-.33C3.93 14.93 3.8 13.5 3.8 12c0-4.52 3.68-8.2 8.2-8.2s8.2 3.68 8.2 8.2-3.68 8.2-8.2 8.2z"
                            />
                        </svg>
                        <span>Chat WhatsApp</span>
                        <svg
                            class="w-3.5 h-3.5 transition-transform duration-300 group-hover:translate-x-1"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M14 5l7 7m0 0l-7 7m7-7H3"
                            ></path>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- SOCIAL MEDIA CHANNELS (Gibson Clean Monochrome Row) -->
            <div class="max-w-4xl mx-auto mb-16">
                <div class="text-center mb-8">
                    <p
                        class="text-[11px] font-bold tracking-[0.25em] uppercase text-neutral-400"
                    >
                        Follow Official Channels
                    </p>
                </div>

                <div
                    class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 md:gap-4"
                >
                    <a
                        v-for="social in socialLinks"
                        :key="social.name"
                        :href="social.url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="group p-5 border border-neutral-800 bg-neutral-950 hover:border-neutral-500 hover:bg-neutral-900/60 transition-all duration-300 flex flex-col items-center justify-center text-center"
                    >
                        <!-- Monochrome Minimalist Icon -->
                        <div
                            class="w-10 h-10 mb-3 flex items-center justify-center text-neutral-300 group-hover:text-white transition-colors duration-300"
                        >
                            <!-- WhatsApp -->
                            <svg
                                v-if="social.icon === 'whatsapp'"
                                class="w-6 h-6 fill-current"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.183-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.181-2.589-5.769-5.765-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.573-.187-.981-.342-2.276-.86-3.764-3.214-3.878-3.366-.115-.153-.927-1.233-.927-2.353 0-1.12.581-1.674.792-1.902.21-.228.461-.284.614-.284.153 0 .306.002.438.008.143.006.335-.054.516.38.188.452.643 1.572.7 1.705.058.132.096.286.019.438-.077.153-.115.247-.23.38-.115.131-.242.277-.344.381-.11.112-.228.235-.1.456.128.22.569.938 1.22 1.516.843.748 1.554.981 1.768 1.085.215.104.34.088.465-.054.125-.143.539-.63.684-.847.145-.216.29-.18.485-.107.195.074 1.233.582 1.445.688.212.106.353.159.404.247.051.088.051.511-.093.916z"
                                />
                                <path
                                    d="M12 2C6.477 2 2 6.477 2 12c0 1.89.525 3.66 1.438 5.168L2.05 21.95l4.89-1.353C8.406 21.493 10.15 22 12 22c5.523 0 10-4.477 10-10S17.523 2 12 2zm0 18.2c-1.61 0-3.11-.47-4.38-1.28l-.31-.2-3.16.87.85-3.08-.2-.33C3.93 14.93 3.8 13.5 3.8 12c0-4.52 3.68-8.2 8.2-8.2s8.2 3.68 8.2 8.2-3.68 8.2-8.2 8.2z"
                                />
                            </svg>

                            <!-- Instagram -->
                            <svg
                                v-else-if="social.icon === 'instagram'"
                                class="w-6 h-6 fill-current"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.79-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"
                                />
                            </svg>

                            <!-- TikTok -->
                            <svg
                                v-else-if="social.icon === 'tiktok'"
                                class="w-6 h-6 fill-current"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64c.298-.002.595.042.88.13V9.4a6.33 6.33 0 0 0-1-.08A6.34 6.34 0 0 0 3 15.66a6.34 6.34 0 0 0 10.82 4.47 6.27 6.27 0 0 0 1.96-4.52V8.92a8.28 8.28 0 0 0 4.81 1.53V7a4.88 4.88 0 0 1-1-.31z"
                                />
                            </svg>

                            <!-- YouTube -->
                            <svg
                                v-else-if="social.icon === 'youtube'"
                                class="w-6 h-6 fill-current"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"
                                />
                            </svg>

                            <!-- Facebook -->
                            <svg
                                v-else-if="social.icon === 'facebook'"
                                class="w-6 h-6 fill-current"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"
                                />
                            </svg>
                        </div>

                        <!-- Label / Handle -->
                        <span
                            class="text-xs font-bold uppercase tracking-wider text-white mb-1 group-hover:text-red-500 transition-colors duration-300"
                        >
                            {{ social.name }}
                        </span>
                        <span
                            class="text-[10px] text-neutral-500 tracking-wider truncate max-w-full font-light"
                        >
                            {{ social.handle }}
                        </span>
                    </a>
                </div>
            </div>

            <!-- ARCHITECTURAL DETAILS STRIP (Gibson Clean Heritage Footer Accent) -->
            <div
                class="pt-12 border-t border-neutral-900 grid grid-cols-1 md:grid-cols-3 gap-8 text-center max-w-4xl mx-auto"
            >
                <div>
                    <h4
                        class="text-[10px] font-bold uppercase tracking-[0.25em] text-neutral-400 mb-2"
                    >
                        Basecamp & Studio
                    </h4>
                    <p class="text-xs text-neutral-300 font-light tracking-wide">
                        {{ locationText }}
                    </p>
                </div>
                <div>
                    <h4
                        class="text-[10px] font-bold uppercase tracking-[0.25em] text-neutral-400 mb-2"
                    >
                        Konsultasi Acara
                    </h4>
                    <p class="text-xs text-neutral-300 font-light tracking-wide">
                        {{ hoursText }}
                    </p>
                </div>
                <div>
                    <h4
                        class="text-[10px] font-bold uppercase tracking-[0.25em] text-neutral-400 mb-2"
                    >
                        Layanan Resmi
                    </h4>
                    <p class="text-xs text-neutral-300 font-light tracking-wide">
                        {{ specializationText }}
                    </p>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import { computed } from "vue";

const props = defineProps({
    customSettings: {
        type: Object,
        default: null,
    },
    adminPhone: {
        type: String,
        default: "6285714777238",
    },
});

const adminPhoneNumber = computed(() => {
    return (
        props.customSettings?.admin_whatsapp_number ||
        props.adminPhone ||
        "6285714777238"
    );
});

const defaultMessage = computed(() => {
    return (
        props.customSettings?.default_whatsapp_message ||
        "Halo Admin Cahaya Production, saya ingin konsultasi mengenai layanan event / musik / wedding."
    );
});

const locationText = computed(() => {
    return (
        props.customSettings?.basecamp_location || "Bekasi - Cikarang, Jawa Barat"
    );
});

const hoursText = computed(() => {
    return (
        props.customSettings?.operational_hours ||
        "Senin - Minggu: 08.00 - 22.00 WIB"
    );
});

const specializationText = computed(() => {
    return (
        props.customSettings?.specialization_text ||
        "Music, Sound, Wedding & Event Organizer"
    );
});

const whatsappUrl = computed(() => {
    return `https://wa.me/${adminPhoneNumber.value}?text=${encodeURIComponent(
        defaultMessage.value,
    )}`;
});

const socialLinks = computed(() => [
    {
        name: "WhatsApp",
        handle: props.customSettings?.whatsapp_handle || "Direct Admin",
        icon: "whatsapp",
        url: whatsappUrl.value,
    },
    {
        name: "Instagram",
        handle: props.customSettings?.instagram_handle || "@cahayaproduction",
        icon: "instagram",
        url: props.customSettings?.instagram_url || "https://instagram.com",
    },
    {
        name: "TikTok",
        handle: props.customSettings?.tiktok_handle || "@cahayaproduction",
        icon: "tiktok",
        url: props.customSettings?.tiktok_url || "https://tiktok.com",
    },
    {
        name: "YouTube",
        handle: props.customSettings?.youtube_handle || "Cahaya Official",
        icon: "youtube",
        url: props.customSettings?.youtube_url || "https://youtube.com",
    },
    {
        name: "Facebook",
        handle: props.customSettings?.facebook_handle || "Cahaya Production",
        icon: "facebook",
        url: props.customSettings?.facebook_url || "https://facebook.com",
    },
]);
</script>
