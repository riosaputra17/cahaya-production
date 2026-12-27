<template>
    <div class="min-h-screen bg-slate-50 flex">
        <!-- Mobile Sidebar Backdrop -->
        <div
            v-if="mobileMenuOpen"
            class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm z-40 lg:hidden"
            @click="mobileMenuOpen = false"
        ></div>

        <!-- Sidebar -->
        <aside
            class="fixed lg:sticky top-0 inset-y-0 left-0 z-50 w-64 lg:w-60 bg-slate-950 text-slate-300 flex flex-col shrink-0 transition-transform duration-200 ease-out lg:translate-x-0 h-screen"
            :class="mobileMenuOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <!-- Brand -->
            <div class="px-4 h-14 flex items-center justify-between border-b border-slate-800/80 shrink-0">
                <a :href="homeUrl" class="flex items-center gap-2.5 group">
                    <div class="w-8 h-8 rounded-lg bg-slate-900 border border-slate-800 flex items-center justify-center overflow-hidden">
                        <img src="/img/auth/Cm_Logo.webp" alt="Logo" class="w-6 h-6 object-contain" />
                    </div>
                    <div class="leading-none">
                        <div class="flex items-baseline">
                            <span class="font-gibson text-xl text-white -rotate-2 inline-block">Cahaya</span>
                            <span class="text-red-500 font-black text-lg ml-0.5">.</span>
                        </div>
                        <p class="text-[8px] font-bold uppercase tracking-[0.26em] text-slate-400">
                            Admin Panel
                        </p>
                    </div>
                </a>
                <button
                    type="button"
                    @click="mobileMenuOpen = false"
                    class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Navigation -->
            <nav class="sidebar-scroll flex-1 overflow-y-auto px-2.5 py-2.5 space-y-3">
                <div v-for="group in navGroups" :key="group.title">
                    <p class="px-2.5 mb-1 text-[9.5px] font-bold uppercase tracking-widest text-slate-500">
                        {{ group.title }}
                    </p>
                    <div class="space-y-0.5">
                        <button
                            v-for="item in group.items"
                            :key="item.key"
                            type="button"
                            @click="navigate(item.key)"
                            class="w-full flex items-center justify-between gap-2 px-2.5 py-[7px] rounded-lg text-[13px] font-semibold transition-all text-left"
                            :class="
                                activeSection === item.key
                                    ? 'bg-red-600 text-white shadow-md shadow-red-600/20'
                                    : 'text-slate-300 hover:bg-slate-800/80 hover:text-white'
                            "
                        >
                            <span class="flex items-center gap-2.5 min-w-0">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="item.icon" />
                                </svg>
                                <span class="truncate">{{ item.label }}</span>
                            </span>
                            <span
                                v-if="item.badge"
                                class="px-1.5 py-0.5 rounded text-[9px] font-extrabold uppercase tracking-wider shrink-0 leading-none"
                                :class="
                                    activeSection === item.key
                                        ? 'bg-white/20 text-white'
                                        : 'bg-amber-500/20 text-amber-300'
                                "
                            >
                                {{ item.badge }}
                            </span>
                        </button>
                    </div>
                </div>
            </nav>

            <!-- User & Logout Footer (Compact) -->
            <div class="p-2.5 border-t border-slate-800/80 shrink-0">
                <div class="flex items-center gap-2 px-2 py-2 rounded-md bg-slate-900/90 border border-slate-800/70">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-red-500 to-amber-500 text-white text-[11px] font-extrabold flex items-center justify-center shrink-0">
                        {{ userInitials }}
                    </div>
                    <div class="min-w-0 flex-1 leading-tight">
                        <p class="text-[11.5px] font-bold text-white truncate">{{ currentUser.name }}</p>
                        <p class="text-[10px] text-slate-400 truncate mt-0.5" :title="currentUser.email">{{ currentUser.email }}</p>
                    </div>
                    <form :action="logoutUrl" method="POST" class="shrink-0">
                        <input type="hidden" name="_token" :value="csrfToken" />
                        <button
                            type="submit"
                            title="Logout"
                            aria-label="Logout"
                            class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-red-600 transition"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 min-w-0 flex flex-col">
            <!-- Top Bar -->
            <header class="sticky top-0 z-30 h-14 bg-white/95 backdrop-blur border-b border-slate-200 px-4 md:px-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button
                        type="button"
                        @click="mobileMenuOpen = true"
                        class="lg:hidden p-1.5 -ml-1.5 rounded-lg text-slate-600 hover:bg-slate-100"
                        aria-label="Buka menu"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div class="min-w-0 leading-tight">
                        <h1 class="text-[15px] md:text-base font-extrabold text-slate-900 truncate">
                            {{ currentMeta.title }}
                        </h1>
                        <p class="text-[11px] text-slate-500 truncate hidden sm:block">
                            {{ currentMeta.subtitle }}
                        </p>
                    </div>
                </div>

                <a
                    :href="homeUrl"
                    target="_blank"
                    rel="noopener"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 transition shrink-0"
                >
                    <svg class="w-3.5 h-3.5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                    <span class="hidden sm:inline">Lihat Website</span>
                </a>
            </header>

            <!-- Active Module Content -->
            <main class="flex-1 p-4 md:p-6 max-w-7xl w-full mx-auto">
                <transition name="view-fade" mode="out-in">
                    <DashboardView
                        v-if="activeSection === 'dashboard'"
                        key="dashboard"
                        :user="currentUser"
                        :homeUrl="homeUrl"
                        @navigate="navigate"
                        @toast="addToast"
                    />
                    <HeroSlidesView
                        v-else-if="activeSection === 'hero-slides'"
                        key="hero-slides"
                        @toast="addToast"
                        @confirm-delete="openConfirmDelete"
                    />
                    <MusicPackagesView
                        v-else-if="activeSection === 'music-packages'"
                        key="music-packages"
                        @toast="addToast"
                        @confirm-delete="openConfirmDelete"
                    />
                    <WeddingPackagesView
                        v-else-if="activeSection === 'wedding-packages'"
                        key="wedding-packages"
                        @toast="addToast"
                        @confirm-delete="openConfirmDelete"
                    />
                    <PortfolioEventsView
                        v-else-if="activeSection === 'portfolio-events'"
                        key="portfolio-events"
                        @toast="addToast"
                        @confirm-delete="openConfirmDelete"
                    />
                    <GalleryPhotosView
                        v-else-if="activeSection === 'gallery-photos'"
                        key="gallery-photos"
                        @toast="addToast"
                        @confirm-delete="openConfirmDelete"
                    />
                    <GalleryVideosView
                        v-else-if="activeSection === 'gallery-videos'"
                        key="gallery-videos"
                        @toast="addToast"
                        @confirm-delete="openConfirmDelete"
                    />
                    <FaqsView
                        v-else-if="activeSection === 'faqs'"
                        key="faqs"
                        @toast="addToast"
                        @confirm-delete="openConfirmDelete"
                    />
                    <SettingsView
                        v-else-if="activeSection === 'settings'"
                        key="settings"
                        @toast="addToast"
                    />
                    <AccountsView
                        v-else-if="activeSection === 'accounts'"
                        key="accounts"
                        :user="currentUser"
                        @toast="addToast"
                        @confirm-delete="openConfirmDelete"
                        @user-updated="handleUserUpdated"
                    />
                    <InvoiceMaintenanceView
                        v-else-if="activeSection === 'invoice'"
                        key="invoice"
                        @navigate="navigate"
                    />
                </transition>
            </main>
        </div>

        <ToastContainer :toasts="toasts" @dismiss="dismissToast" />

        <ConfirmModal
            :show="confirmState.show"
            :title="confirmState.title"
            :message="confirmState.message"
            :loading="confirmState.loading"
            @cancel="confirmState.show = false"
            @confirm="executeConfirmDelete"
        />
    </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from "vue";
import ToastContainer from "./Components/ToastContainer.vue";
import ConfirmModal from "./Components/ConfirmModal.vue";
import DashboardView from "./Views/DashboardView.vue";
import HeroSlidesView from "./Views/HeroSlidesView.vue";
import MusicPackagesView from "./Views/MusicPackagesView.vue";
import WeddingPackagesView from "./Views/WeddingPackagesView.vue";
import PortfolioEventsView from "./Views/PortfolioEventsView.vue";
import GalleryPhotosView from "./Views/GalleryPhotosView.vue";
import GalleryVideosView from "./Views/GalleryVideosView.vue";
import FaqsView from "./Views/FaqsView.vue";
import SettingsView from "./Views/SettingsView.vue";
import AccountsView from "./Views/AccountsView.vue";
import InvoiceMaintenanceView from "./Views/InvoiceMaintenanceView.vue";
import { extractErrorMessage } from "./utils";

const props = defineProps({
    initialUser: { type: Object, default: () => ({ name: "Admin", email: "" }) },
    logoutUrl: { type: String, default: "/logout" },
    homeUrl: { type: String, default: "/" },
});

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || "";
const mobileMenuOpen = ref(false);
const currentUser = ref({
    name: props.initialUser?.name || "Admin",
    email: props.initialUser?.email || "",
});

const handleUserUpdated = (updated) => {
    if (!updated) return;
    currentUser.value = {
        ...currentUser.value,
        name: updated.name ?? currentUser.value.name,
        email: updated.email ?? currentUser.value.email,
    };
};

const navGroups = [
    {
        title: "Utama",
        items: [
            {
                key: "dashboard",
                label: "Dashboard",
                icon: "M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6",
            },
        ],
    },
    {
        title: "Konten Website",
        items: [
            {
                key: "hero-slides",
                label: "Banner Utama",
                icon: "M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z",
            },
            {
                key: "music-packages",
                label: "Paket Musik",
                icon: "M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3",
            },
            {
                key: "wedding-packages",
                label: "Paket Wedding",
                icon: "M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z",
            },
            {
                key: "portfolio-events",
                label: "Portofolio Event",
                icon: "M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z",
            },
            {
                key: "gallery-photos",
                label: "Galeri Foto",
                icon: "M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z",
            },
            {
                key: "gallery-videos",
                label: "Galeri Video",
                icon: "M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z",
            },
            {
                key: "faqs",
                label: "FAQ",
                icon: "M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z",
            },
        ],
    },
    {
        title: "Pengaturan",
        items: [
            {
                key: "settings",
                label: "Info Kontak & Sosmed",
                icon: "M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z",
            },
            {
                key: "accounts",
                label: "Akun & Password",
                icon: "M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z",
            },
        ],
    },
    {
        title: "Transaksi",
        items: [
            {
                key: "invoice",
                label: "Invoice",
                badge: "Next",
                icon: "M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z",
            },
        ],
    },
];

const metaMap = {
    dashboard: {
        title: "Dashboard",
        subtitle: "Ringkasan status konten & informasi website Cahaya Production",
    },
    "hero-slides": {
        title: "Banner Utama",
        subtitle: "Foto background, judul, deskripsi & tombol di halaman depan",
    },
    "music-packages": {
        title: "Paket Musik",
        subtitle: "Kelola pricelist hiburan musik, poster, dan daftar fasilitas",
    },
    "wedding-packages": {
        title: "Paket Wedding",
        subtitle: "Kelola paket wedding beserta rincian Make Up, Dekorasi, Tenda & Dokumentasi",
    },
    "portfolio-events": {
        title: "Portofolio Event",
        subtitle: "Dokumentasi acara yang telah ditangani Cahaya Production",
    },
    "gallery-photos": {
        title: "Galeri Foto",
        subtitle: "Upload banyak foto sekaligus & atur kategori galeri",
    },
    "gallery-videos": {
        title: "Galeri Video",
        subtitle: "Daftar video dokumentasi YouTube dengan preview thumbnail",
    },
    faqs: {
        title: "FAQ",
        subtitle: "Pertanyaan dan jawaban yang sering ditanyakan klien",
    },
    settings: {
        title: "Info Kontak & Media Sosial",
        subtitle: "Pengaturan nomor WA admin, nama & link sosmed, lokasi basecamp & jam operasional",
    },
    accounts: {
        title: "Akun & Password",
        subtitle: "Kelola profil Anda, ubah password, serta tambah atau hapus akun login admin",
    },
    invoice: {
        title: "Invoice & Penagihan",
        subtitle: "Status: Dalam Pengembangan (Tahap Berikutnya)",
    },
};

const validKeys = Object.keys(metaMap);

const parseSectionFromPath = () => {
    const path = window.location.pathname.replace(/\/+$/, "");
    if (path === "/admin" || path === "") return "dashboard";
    const sub = path.replace(/^\/admin\//, "");
    return validKeys.includes(sub) ? sub : "dashboard";
};

const activeSection = ref(parseSectionFromPath());

const currentMeta = computed(() => metaMap[activeSection.value] || metaMap.dashboard);

const userInitials = computed(() => {
    const name = currentUser.value?.name || "A";
    return name
        .split(" ")
        .filter(Boolean)
        .slice(0, 2)
        .map((n) => n[0].toUpperCase())
        .join("");
});

const navigate = (section) => {
    if (!validKeys.includes(section)) return;
    activeSection.value = section;
    mobileMenuOpen.value = false;
    const targetPath = section === "dashboard" ? "/admin" : `/admin/${section}`;
    if (window.location.pathname !== targetPath) {
        window.history.pushState({ section }, "", targetPath);
    }
    window.scrollTo({ top: 0, behavior: "smooth" });
};

const handlePopState = () => {
    activeSection.value = parseSectionFromPath();
};

// Toast notification system
const toasts = ref([]);
const addToast = ({ type = "success", message = "" }) => {
    const id = `${Date.now()}-${Math.random()}`;
    toasts.value.push({ id, type, message });
    setTimeout(() => dismissToast(id), 3800);
};
const dismissToast = (id) => {
    toasts.value = toasts.value.filter((t) => t.id !== id);
};

// Global delete confirmation modal
const confirmState = ref({
    show: false,
    title: "Konfirmasi Hapus",
    message: "",
    loading: false,
    onConfirm: null,
});

const openConfirmDelete = ({ title, message, onConfirm }) => {
    confirmState.value = {
        show: true,
        title: title || "Konfirmasi Hapus",
        message: message || "Data yang dihapus tidak dapat dikembalikan.",
        loading: false,
        onConfirm,
    };
};

const executeConfirmDelete = async () => {
    if (typeof confirmState.value.onConfirm !== "function") return;
    try {
        confirmState.value.loading = true;
        await confirmState.value.onConfirm();
        confirmState.value.show = false;
    } catch (err) {
        addToast({ type: "error", message: extractErrorMessage(err, "Gagal menghapus data.") });
    } finally {
        confirmState.value.loading = false;
    }
};

onMounted(() => window.addEventListener("popstate", handlePopState));
onUnmounted(() => window.removeEventListener("popstate", handlePopState));
</script>

<style scoped>
.sidebar-scroll {
    scrollbar-width: thin;
    scrollbar-color: rgba(148, 163, 184, 0.25) transparent;
}
.sidebar-scroll::-webkit-scrollbar {
    width: 4px;
}
.sidebar-scroll::-webkit-scrollbar-track {
    background: transparent;
}
.sidebar-scroll::-webkit-scrollbar-thumb {
    background-color: rgba(148, 163, 184, 0.25);
    border-radius: 9999px;
}
.sidebar-scroll::-webkit-scrollbar-thumb:hover {
    background-color: rgba(148, 163, 184, 0.45);
}

.view-fade-enter-active,
.view-fade-leave-active {
    transition: opacity 0.14s ease, transform 0.14s ease;
}
.view-fade-enter-from {
    opacity: 0;
    transform: translateY(4px);
}
.view-fade-leave-to {
    opacity: 0;
}
</style>
