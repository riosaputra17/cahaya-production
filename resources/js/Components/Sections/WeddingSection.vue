<template>
    <section
        id="wedding"
        class="min-h-screen py-24 bg-slate-50 relative border-t border-gray-200"
    >
        <!-- HEADER SECTION (Tetap ditahan di tengah agar rapi) -->
        <div
            class="max-w-7xl mx-auto w-full px-4 md:px-8 relative z-10 text-center mb-12 md:mb-16"
        >
            <h2
                class="text-3xl md:text-5xl font-black mb-4 tracking-tighter uppercase text-gray-900"
            >
                Price List
                <span
                    class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-600 to-yellow-500"
                    >Wedding Organizer</span
                >
            </h2>
            <p
                class="text-gray-600 text-sm md:text-base max-w-2xl mx-auto tracking-wide"
            >
                Ciptakan momen sakral yang tak terlupakan. Percayakan hari
                bahagia Anda pada layanan profesional kami.
            </p>
        </div>

        <!-- GRID KARTU (FULL WIDTH - Menyesuaikan layar seperti Gibson) -->

        <div class="w-full px-4 md:px-8 lg:px-12 relative z-10">
            <div
                class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8 lg:gap-10"
            >
                <div
                    v-for="(pkg, index) in displayPackages"
                    :key="index"
                    class="group relative overflow-hidden rounded-lg min-h-[450px] lg:min-h-[650px] flex flex-col justify-end cursor-pointer shadow-xl hover:shadow-2xl border border-gray-200 transition-all duration-500"
                >
                    <!-- Background Image -->
                    <img
                        :src="pkg.bgImage"
                        :alt="pkg.name"
                        loading="lazy"
                        decoding="async"
                        class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                    />
                    <!-- Overlay Gradasi Hitam di KARTU -->
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/50 to-transparent opacity-90"
                    ></div>

                    <!-- Konten Singkat Kartu -->
                    <div
                        class="relative z-10 p-6 md:p-8 transform transition-transform duration-500 group-hover:-translate-y-2"
                    >
                        <h3
                            class="text-2xl md:text-3xl lg:text-4xl font-black uppercase tracking-wider mb-2"
                            :class="pkg.cardColorClass"
                        >
                            {{ pkg.name }}
                        </h3>
                        <p
                            class="text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-6"
                        >
                            {{ pkg.price }}
                        </p>

                        <!-- Poin Singkat disembunyikan di layar kecil jika perlu, atau tetap dibiarkan -->
                        <ul class="space-y-2 mb-8">
                            <li
                                v-for="(summary, i) in pkg.summary"
                                :key="i"
                                class="text-gray-200 text-sm md:text-base font-light flex items-center"
                            >
                                <span
                                    class="w-1.5 h-1.5 rounded-full bg-gray-400 mr-3"
                                ></span>
                                {{ summary }}
                            </li>
                        </ul>

                        <button
                            @click="openModal(pkg)"
                            class="w-full bg-white/20 backdrop-blur-md border border-white/50 hover:bg-white hover:text-black text-white font-bold py-3 md:py-4 rounded-full uppercase tracking-widest text-xs md:text-sm transition-colors duration-300"
                        >
                            Lihat Detail Lengkap
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL (Pop-up) LIGHT GLASSMORPHISM (Tetap sama seperti sebelumnya) -->
        <transition name="fade">
            <div
                v-if="selectedPackage"
                class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6"
            >
                <div
                    class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"
                    @click="closeModal"
                ></div>
                <div
                    class="relative w-full max-w-5xl border border-gray-200 rounded-3xl shadow-2xl overflow-hidden max-h-[90vh] flex flex-col"
                >
                    <img
                        :src="selectedPackage.bgImage"
                        :alt="selectedPackage.name"
                        decoding="async"
                        class="absolute inset-0 w-full h-full object-cover"
                    />
                    <div
                        class="absolute inset-0 bg-white/85 backdrop-blur-md"
                    ></div>
                    <div
                        class="relative z-10 px-8 py-6 border-b border-gray-300 bg-white/50 flex justify-between items-center"
                    >
                        <div>
                            <h3
                                class="text-2xl md:text-3xl font-black uppercase"
                                :class="selectedPackage.modalColorClass"
                            >
                                {{ selectedPackage.name }}
                            </h3>
                            <p class="text-gray-700 mt-1 font-bold">
                                {{ selectedPackage.price }}
                            </p>
                        </div>
                        <button
                            @click="closeModal"
                            class="text-gray-600 hover:text-gray-900 transition-colors bg-white/50 hover:bg-white backdrop-blur-md rounded-full p-2 border border-gray-300"
                        >
                            <svg
                                class="w-6 h-6"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"
                                ></path>
                            </svg>
                        </button>
                    </div>
                    <div
                        class="relative z-10 p-8 overflow-y-auto custom-scrollbar-light"
                    >
                        <div
                            class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-10"
                        >
                            <div
                                v-for="(
                                    items, category
                                ) in selectedPackage.details"
                                :key="category"
                            >
                                <h4
                                    class="text-lg font-bold text-gray-900 uppercase tracking-widest mb-4 border-b border-gray-300 pb-2 flex items-center"
                                >
                                    <span
                                        class="w-2 h-2 rounded-full mr-3"
                                        :class="selectedPackage.bgBadgeClass"
                                    ></span>
                                    {{ formatCategoryName(category) }}
                                </h4>
                                <ul class="space-y-3">
                                    <li
                                        v-for="(item, idx) in items"
                                        :key="idx"
                                        class="text-sm text-gray-700 font-medium flex items-start"
                                    >
                                        <svg
                                            class="w-4 h-4 mr-3 mt-0.5 text-gray-500 flex-shrink-0"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                                            ></path>
                                        </svg>
                                        {{ item }}
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div
                        class="relative z-10 px-8 py-6 border-t border-gray-300 bg-white/60 flex justify-end"
                    >
                        <a
                            :href="getWhatsappWeddingUrl(selectedPackage)"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 px-8 rounded-full uppercase tracking-widest text-xs transition-colors duration-300 flex items-center shadow-lg"
                        >
                            <svg
                                class="w-4 h-4 mr-2"
                                fill="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.183-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.181-2.589-5.769-5.765-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.573-.187-.981-.342-2.276-.86-3.764-3.214-3.878-3.366-.115-.153-.927-1.233-.927-2.353 0-1.12.581-1.674.792-1.902.21-.228.461-.284.614-.284.153 0 .306.002.438.008.143.006.335-.054.516.38.188.452.643 1.572.7 1.705.058.132.096.286.019.438-.077.153-.115.247-.23.38-.115.131-.242.277-.344.381-.11.112-.228.235-.1.456.128.22.569.938 1.22 1.516.843.748 1.554.981 1.768 1.085.215.104.34.088.465-.054.125-.143.539-.63.684-.847.145-.216.29-.18.485-.107.195.074 1.233.582 1.445.688.212.106.353.159.404.247.051.088.051.511-.093.916z"
                                />
                            </svg>
                            Booking via WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </transition>
    </section>
</template>

<script setup>
import { ref, computed } from "vue";

const props = defineProps({
    customPackages: {
        type: Array,
        default: () => [],
    },
    adminPhone: {
        type: String,
        default: "6285714777238",
    },
});

const adminPhoneNumber = "6285714777238";

const formatImageUrl = (url) => {
    if (!url) return "/img/product/PriceList_wd2.webp";
    if (url.startsWith("http") || url.startsWith("/")) return url;
    return `/storage/${url}`;
};

const getWhatsappWeddingUrl = (pkg) => {
    if (!pkg) return "#";
    const phone = props.adminPhone || adminPhoneNumber;
    const message = `Halo Admin Cahaya Production, saya ingin booking / konsultasi untuk ${pkg.name} (${pkg.price}). Mohon informasi jadwal pertemuan dan ketersediaan tanggalnya.`;
    return `https://wa.me/${phone}?text=${encodeURIComponent(message)}`;
};

const selectedPackage = ref(null);

const openModal = (pkg) => {
    selectedPackage.value = pkg;
    document.body.style.overflow = "hidden";
};

const closeModal = () => {
    selectedPackage.value = null;
    document.body.style.overflow = "";
};

const formatCategoryName = (name) => {
    const names = {
        makeUp: "Make Up & Busana",
        dekorasi: "Dekorasi",
        tenda: "Tenda & Kelengkapan",
        dokumentasi: "Dokumentasi",
    };
    return names[name] || name;
};

const displayPackages = computed(() => {
    return (props.customPackages || []).map((pkg, idx) => {
        const details = {
            makeUp: [],
            dekorasi: [],
            tenda: [],
            dokumentasi: [],
        };
        if (pkg.items && Array.isArray(pkg.items)) {
            pkg.items.forEach((item) => {
                const cat = item.category || 'dekorasi';
                if (!details[cat]) details[cat] = [];
                details[cat].push(item.item_name);
            });
        }

        const colorThemes = [
            { card: 'text-slate-300', modal: 'text-slate-700', badge: 'bg-slate-500' },
            { card: 'text-yellow-400', modal: 'text-yellow-600', badge: 'bg-yellow-500' },
            { card: 'text-rose-300', modal: 'text-rose-600', badge: 'bg-rose-500' },
        ];
        const theme = colorThemes[idx % colorThemes.length];

        return {
            id: pkg.id,
            name: pkg.name,
            price: pkg.price_display || pkg.price,
            bgImage: formatImageUrl(pkg.bg_image || pkg.bgImage),
            cardColorClass: theme.card,
            modalColorClass: theme.modal,
            bgBadgeClass: theme.badge,
            summary: Array.isArray(pkg.summary_points) ? pkg.summary_points : [],
            details,
        };
    });
});
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.4s ease;
}
.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}

/* Scrollbar khusus untuk tema terang */
.custom-scrollbar-light::-webkit-scrollbar {
    width: 6px;
}
.custom-scrollbar-light::-webkit-scrollbar-track {
    background: transparent;
}
.custom-scrollbar-light::-webkit-scrollbar-thumb {
    background: #cbd5e1; /* gray-300 */
    border-radius: 10px;
}
.custom-scrollbar-light::-webkit-scrollbar-thumb:hover {
    background: #94a3b8; /* gray-400 */
}
</style>
