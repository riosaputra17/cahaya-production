<template>
    <div class="max-w-4xl mx-auto space-y-6">
        <!-- Main Notice Card -->
        <div class="relative overflow-hidden rounded-lg bg-white border border-amber-200 shadow-sm p-8 md:p-10 text-center">
            <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-amber-500 via-orange-500 to-red-500"></div>

            <div class="mx-auto w-16 h-16 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center mb-5 ring-8 ring-amber-50">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>

            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-extrabold uppercase tracking-wider mb-3">
                <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                Next Step &bull; Dalam Pengembangan
            </span>

            <h2 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
                Modul Invoice &amp; Penagihan Sedang Disiapkan
            </h2>
            <p class="text-sm md:text-base text-slate-600 mt-3 max-w-xl mx-auto leading-relaxed">
                Sesuai rencana pengembangan bertahap, saat ini panel admin difokuskan terlebih dahulu pada pengelolaan foto, deskripsi, paket layanan, dan informasi website. Modul <strong>Invoice</strong> akan diaktifkan pada tahap berikutnya.
            </p>

            <div class="flex flex-wrap items-center justify-center gap-3 mt-7">
                <button
                    type="button"
                    @click="$emit('navigate', 'dashboard')"
                    class="px-5 py-2.5 rounded-md bg-slate-900 hover:bg-slate-800 text-sm font-bold text-white transition"
                >
                    Kembali ke Dashboard
                </button>
                <button
                    type="button"
                    @click="$emit('navigate', 'music-packages')"
                    class="px-5 py-2.5 rounded-md border border-slate-300 bg-white hover:bg-slate-50 text-sm font-semibold text-slate-700 transition"
                >
                    Siapkan Data Paket Musik
                </button>
            </div>
        </div>

        <!-- Planned Capabilities -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div
                v-for="item in roadmap"
                :key="item.step"
                class="bg-white rounded-lg border border-slate-200 p-5"
            >
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100 text-slate-700 text-xs font-extrabold mb-3">
                    {{ item.step }}
                </span>
                <h3 class="text-sm font-bold text-slate-900">{{ item.title }}</h3>
                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">{{ item.desc }}</p>
            </div>
        </div>

        <!-- Preview Banner -->
        <div class="rounded-lg bg-slate-50 border border-slate-200 p-5 flex flex-col sm:flex-row sm:items-center gap-4">
            <div class="w-10 h-10 rounded-md bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <p class="text-xs text-slate-600 leading-relaxed">
                <strong>Tips Persiapan:</strong> Mulai lengkapi kolom <em>Nominal Angka</em> pada setiap Paket Musik dan rincian layanan Paket Wedding sejak sekarang agar nantinya saat fitur Invoice rilis, pembuatan tagihan otomatis tinggal pilih paket!
            </p>
        </div>
    </div>
</template>

<script setup>
defineEmits(["navigate"]);

const roadmap = [
    {
        step: "01",
        title: "Terhubung ke Data Paket",
        desc: "Cukup pilih klien dan paket musik/wedding yang sudah tersedia — harga dan rincian fasilitas otomatis masuk ke draft invoice.",
    },
    {
        step: "02",
        title: "Perhitungan DP & Pelunasan",
        desc: "Catat diskon, biaya tambahan (transport/genset), pembayaran DP, dan sisa tagihan dengan status warna yang jelas.",
    },
    {
        step: "03",
        title: "PDF & Kirim WhatsApp",
        desc: "Cetak invoice rapi dalam format PDF berlogo Cahaya Production dan kirim ringkasan tagihan langsung ke WhatsApp klien.",
    },
];
</script>
