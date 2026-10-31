<template>
    <section
        id="faq"
        class="py-24 bg-slate-50 relative border-t border-gray-200"
    >
        <div class="max-w-7xl mx-auto px-4 md:px-8">
            <!-- 1. TRUST STATS BAR -->
            <div
                class="grid grid-cols-2 lg:grid-cols-4 gap-6 p-8 bg-white border border-gray-200 rounded-xl shadow-sm mb-20"
            >
                <div
                    v-for="(stat, sIdx) in trustStats"
                    :key="sIdx"
                    class="text-center px-4"
                    :class="{
                        'border-r border-gray-200': sIdx < trustStats.length - 1,
                    }"
                >
                    <p
                        class="text-3xl md:text-5xl font-black text-gray-900 tracking-tight mb-1"
                    >
                        {{ stat.number }}
                    </p>
                    <p
                        class="text-xs md:text-sm font-bold uppercase tracking-wider text-red-600 mb-1"
                    >
                        {{ stat.label }}
                    </p>
                    <p class="text-xs text-gray-500 font-light hidden sm:block">
                        {{ stat.desc }}
                    </p>
                </div>
            </div>

            <!-- 2. ALUR PEMESANAN (HOW TO BOOK) -->
            <div class="mb-20">
                <div class="text-center max-w-2xl mx-auto mb-14">
                    <span
                        class="text-xs font-bold tracking-[0.25em] uppercase text-red-600 mb-2 inline-block"
                    >
                        Simple Process
                    </span>
                    <h2
                        class="text-3xl md:text-4xl font-black uppercase text-gray-900 tracking-tight mb-4"
                    >
                        Alur
                        <span
                            class="text-transparent bg-clip-text bg-gradient-to-r from-red-600 to-red-500"
                            >Pemesanan</span
                        >
                    </h2>
                    <p class="text-gray-600 text-sm md:text-base font-light">
                        4 langkah mudah dan transparan untuk memastikan acara
                        impian Anda terlaksana dengan sempurna.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div
                        v-for="(step, idx) in bookingSteps"
                        :key="idx"
                        class="p-6 bg-white border border-gray-200 rounded-lg hover:border-gray-400 hover:shadow-md transition-all duration-300 flex flex-col justify-between"
                    >
                        <div>
                            <span
                                class="text-3xl font-black text-red-600/30 tracking-tight block mb-4"
                            >
                                0{{ idx + 1 }}
                            </span>
                            <h3
                                class="text-lg font-bold text-gray-900 uppercase tracking-wide mb-2"
                            >
                                {{ step.title }}
                            </h3>
                            <p
                                class="text-xs md:text-sm text-gray-600 leading-relaxed font-light"
                            >
                                {{ step.description }}
                            </p>
                        </div>
                        <div class="w-8 h-[2px] bg-red-600 mt-6"></div>
                    </div>
                </div>
            </div>

            <!-- 3. FAQ ACCORDION -->
            <div class="max-w-4xl mx-auto">
                <div class="text-center mb-12">
                    <span
                        class="text-xs font-bold tracking-[0.25em] uppercase text-red-600 mb-2 inline-block"
                    >
                        Questions & Answers
                    </span>
                    <h2
                        class="text-3xl md:text-4xl font-black uppercase text-gray-900 tracking-tight mb-4"
                    >
                        Tanya Jawab
                        <span
                            class="text-transparent bg-clip-text bg-gradient-to-r from-red-600 to-red-500"
                            >Umum</span
                        >
                    </h2>
                    <p class="text-gray-600 text-sm md:text-base font-light">
                        Jawaban atas pertanyaan yang paling sering diajukan oleh
                        klien kami seputar layanan dan operasional.
                    </p>
                </div>

                <div class="space-y-4">
                    <div
                        v-for="(faq, fIndex) in faqList"
                        :key="fIndex"
                        class="border border-gray-200 bg-white rounded-lg overflow-hidden transition-colors"
                    >
                        <button
                            @click="toggleFaq(fIndex)"
                            class="w-full px-6 py-5 text-left flex items-center justify-between gap-4 font-bold text-gray-900 text-sm md:text-base hover:text-red-600 transition-colors"
                        >
                            <span>{{ faq.question }}</span>
                            <svg
                                class="w-5 h-5 flex-shrink-0 transition-transform duration-300"
                                :class="{ 'rotate-180 text-red-600': activeFaq === fIndex }"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M19 9l-7 7-7-7"
                                />
                            </svg>
                        </button>

                        <div
                            v-show="activeFaq === fIndex"
                            class="px-6 pb-6 pt-2 text-xs md:text-sm text-gray-600 leading-relaxed font-light border-t border-gray-100"
                        >
                            {{ faq.answer }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import { ref } from "vue";

// Data Angka Pencapaian (Trust Stats)
const trustStats = [
    {
        number: "500+",
        label: "Acara Sukses",
        desc: "Konser, wedding & gathering terlaksana",
    },
    {
        number: "10+",
        label: "Tahun Dedikasi",
        desc: "Pengalaman di industri hiburan & panggung",
    },
    {
        number: "100%",
        label: "On-Time Setup",
        desc: "Peralatan siap sebelum rundown dimulai",
    },
    {
        number: "50+",
        label: "Partner Musisi",
        desc: "Penyanyi, musisi & teknisi profesional",
    },
];

// Data Alur Pemesanan
const bookingSteps = [
    {
        title: "Pilih & Konsultasi",
        description:
            "Tentukan paket atau kebutuhan alat Anda. Hubungi WhatsApp admin untuk berdiskusi dan memeriksa ketersediaan tanggal acara.",
    },
    {
        title: "Penawaran & Survey",
        description:
            "Dapatkan invoice penawaran resmi. Tim teknis kami siap melakukan survey ke venue atau lokasi acara bila diperlukan.",
    },
    {
        title: "Kunci Jadwal (DP)",
        description:
            "Amankan tanggal acara Anda dengan pembayaran uang muka (DP). Jadwal unit alat dan kru resmi dikunci untuk Anda.",
    },
    {
        title: "Loading & Eksekusi",
        description:
            "Kru hadir di lokasi untuk instalasi panggung, lighting, dan soundcheck hingga acara selesai dengan lancar.",
    },
];

// Data FAQ
const faqList = [
    {
        question: "Wilayah mana saja yang dicakup oleh layanan Cahaya Production?",
        answer: "Kami berbasis di Bekasi - Cikarang dan secara rutin melayani seluruh area Jabodetabek, Karawang, Purwakarta, Subang, hingga kota-kota lain di Jawa Barat dan sekitarnya.",
    },
    {
        question: "Kapan tim kru mulai melakukan loading dan instalasi alat di lokasi?",
        answer: "Untuk event panggung besar, konser, atau live streaming, tim kami biasanya melakukan loading H-1 atau minimal 6-8 jam sebelum acara dimulai agar proses soundcheck maksimal dan aman.",
    },
    {
        question: "Apakah bisa request daftar lagu (setlist) atau konsep khusus?",
        answer: "Sangat bisa. Anda dapat berkoordinasi langsung dengan tim kami untuk menentukan genre, daftar lagu favorit, maupun susunan hiburan khusus sesuai tema acara Anda.",
    },
    {
        question: "Bagaimana jika kami hanya membutuhkan sewa alat tertentu (genset, lighting, atau sound saja)?",
        answer: "Kami melayani sewa satuan (ala carte) seperti genset silent, panggung rigging, lighting beam, LED videotron, hingga multi-camera streaming. Silakan hubungi admin kami untuk penawaran kustom.",
    },
    {
        question: "Bagaimana skema pembayaran dan jaminan tanggal booking?",
        answer: "Tanggal acara resmi terkunci setelah pembayaran DP sebesar 30-50%. Sisa pelunasan dapat diselesaikan H-1 atau setelah seluruh setup panggung selesai di lokasi sebelum acara dimulai.",
    },
];

const activeFaq = ref(0);

const toggleFaq = (index) => {
    activeFaq.value = activeFaq.value === index ? null : index;
};
</script>
