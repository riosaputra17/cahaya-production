<template>
    <section
        id="music"
        class="min-h-screen py-24 bg-white relative border-t border-gray-200 overflow-hidden"
    >
        <div class="max-w-7xl mx-auto w-full px-4 md:px-8 relative z-10">
            <!-- HEADER SECTION -->
            <div class="text-center mb-12 md:mb-16">
                <span
                    class="text-xs font-bold tracking-[0.3em] uppercase text-red-600 mb-2 inline-block"
                >
                    Live Entertainment
                </span>
                <h2
                    class="text-3xl md:text-5xl font-black mb-4 tracking-tighter uppercase text-gray-900"
                >
                    Pricelist
                    <span
                        class="text-transparent bg-clip-text bg-gradient-to-r from-red-600 to-red-500"
                        >Music 2026</span
                    >
                </h2>
                <div class="w-12 h-[2px] bg-red-600 mx-auto mb-6"></div>
                <p
                    class="text-gray-600 text-sm md:text-base max-w-2xl mx-auto tracking-wide font-light leading-relaxed"
                >
                    Siap melayani event Anda. Pilih paket hiburan yang sesuai
                    dengan skala acara Anda, dari panggung megah hingga perayaan
                    intim.
                </p>
            </div>
        </div>

        <!-- GRID KARTU -->
        <div class="w-full px-4 md:px-8 lg:px-12 relative z-10">
            <div
                class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8"
            >
                <div
                    v-for="(pkg, index) in activePackages"
                    :key="index"
                    class="group relative overflow-hidden rounded-xl min-h-[520px] lg:min-h-[580px] flex flex-col justify-end shadow-xl border border-gray-200 transition-all duration-500 hover:shadow-2xl hover:-translate-y-1 cursor-pointer bg-neutral-950"
                >
                    <!-- Background Image (Luas Penuh Seluruh Kartu) -->
                    <img
                        :src="formatImageUrl(pkg.bgImage)"
                        :alt="pkg.name"
                        class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                    />

                    <!-- Overlay Gradasi Gelap Natural -->
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/60 to-black/25 transition-colors duration-500 group-hover:from-black group-hover:via-black/65"
                    ></div>

                    <!-- Konten Kartu di Atas Gambar -->
                    <div
                        class="relative z-10 p-6 md:p-8 flex flex-col h-full justify-end text-left"
                    >
                        <!-- Badge Best Seller -->
                        <div v-if="pkg.isPopular" class="mb-3">
                            <span
                                class="bg-red-600 text-white text-[10px] font-black tracking-widest uppercase px-3 py-1.5 rounded-full shadow-md"
                            >
                                Best Seller
                            </span>
                        </div>

                        <!-- Judul Paket Utama -->
                        <h3
                            class="text-xl md:text-2xl font-black uppercase tracking-wider text-white mb-4 drop-shadow-md"
                        >
                            {{ pkg.name }}
                        </h3>

                        <!-- List Fitur & Spesifikasi -->
                        <ul class="space-y-2 mb-6">
                            <li
                                v-for="(feature, fIndex) in pkg.features"
                                :key="fIndex"
                                class="flex items-start"
                            >
                                <span
                                    class="w-1.5 h-1.5 rounded-full bg-red-500 mt-2 mr-3 flex-shrink-0 shadow-sm"
                                ></span>
                                <span
                                    class="text-xs md:text-sm text-white font-bold leading-relaxed drop-shadow-[0_1px_3px_rgba(0,0,0,0.95)]"
                                >
                                    {{ feature }}
                                </span>
                            </li>
                        </ul>

                        <!-- Bottom Row: Informasi Harga Tetap di Bawah + Tombol Booking -->
                        <div
                            class="mt-auto pt-4 border-t border-white/20 flex items-center justify-between gap-3"
                        >
                            <div>
                                <span
                                    class="text-[10px] font-bold uppercase tracking-wider text-neutral-300 block leading-tight drop-shadow-sm"
                                >
                                    Harga Paket
                                </span>
                                <span
                                    class="text-2xl md:text-3xl font-black text-white tracking-tight drop-shadow-md"
                                >
                                    {{ pkg.price }}
                                </span>
                            </div>

                            <a
                                :href="getWhatsappPackageUrl(pkg.name)"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 bg-white text-black font-bold py-2.5 px-5 rounded-full text-xs md:text-sm tracking-wider uppercase transition-colors duration-300 hover:bg-red-600 hover:text-white shadow-lg whitespace-nowrap"
                            >
                                <span>Pesan</span>
                                <svg
                                    class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M14 5l7 7m0 0l-7 7m7-7H3"
                                    />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import { computed } from "vue";

const props = defineProps({
    customPackages: {
        type: Array,
        default: () => [],
    },
    adminPhone: {
        type: String,
        default: "6281234567890",
    },
});

const formatImageUrl = (url) => {
    if (!url) return "/img/product/PriceList3.png";
    if (url.startsWith("http") || url.startsWith("/")) return url;
    return `/storage/${url}`;
};

const defaultPackages = [
    {
        name: "Dangdut Full Live",
        price: "Rp 30 Juta",
        isPopular: true,
        bgImage: "/img/product/PriceList3.png",
        features: [
            "Line Array 20.000 Watt",
            "Panggung 10x8 & Cover Sound",
            "Peralatan Musik Full Set",
            "Lighting Fullset",
            "Live Streaming 4 Camera",
            "Genset 2 Unit",
            "Singer 6 & MC Musik 1",
        ],
    },
    {
        name: "Band Ambyar Live",
        price: "Rp 15 Juta",
        isPopular: false,
        bgImage: "/img/product/organtunggal1.png",
        features: [
            "Line Array 10.000 Watt",
            "Panggung 8x6 & Lighting",
            "Musik Dangdut & Band",
            "Lighting Semi Set",
            "Live Streaming 3 Camera",
            "Genset 1 Unit",
            "Singer 5 & MC Musik 1",
        ],
    },
    {
        name: "Organ Tunggal 1",
        price: "Rp 9 Juta",
        isPopular: false,
        bgImage: "/img/product/PriceList2.jpg",
        features: [
            "Line Array 10.000 Watt",
            "Panggung 6x6 & Lighting",
            "Peralatan Musik Full Set",
            "Lighting Set Organ Tunggal",
            "Genset 1 Unit",
            "Singer 4 & MC Musik 1",
        ],
    },
    {
        name: "Organ Tunggal 2",
        price: "Rp 7 Juta",
        isPopular: false,
        bgImage: "/img/product/PriceList2.jpg",
        features: [
            "Ground Stage 8.000 Watt",
            "Panggung 6x6",
            "Peralatan Musik Full Set",
            "Lighting",
            "Singer 4 & MC Musik 1",
        ],
    },
];

const activePackages = computed(() => {
    if (props.customPackages && props.customPackages.length > 0) {
        return props.customPackages.map((pkg) => {
            const features = (pkg.features || []).map((f) =>
                typeof f === "object" ? f.feature_name : f,
            );
            return {
                ...pkg,
                features,
                bgImage: pkg.bg_image || pkg.bgImage,
                price: pkg.price_display || pkg.price,
                isPopular:
                    pkg.is_popular !== undefined
                        ? pkg.is_popular
                        : pkg.isPopular,
            };
        });
    }
    return defaultPackages;
});

const getWhatsappPackageUrl = (packageName) => {
    const phone = props.adminPhone || "6281234567890";
    const message = `Halo Admin Cahaya Production, saya ingin memesan / konsultasi mengenai ${packageName}. Mohon informasi jadwal dan ketersediaan tanggalnya.`;
    return `https://wa.me/${phone}?text=${encodeURIComponent(message)}`;
};
</script>
