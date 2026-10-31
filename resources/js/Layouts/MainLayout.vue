<template>
    <div
        class="min-h-screen bg-gray-900 text-white font-sans selection:bg-red-600 selection:text-white"
    >
        <Navbar />

        <main>
            <slot />
        </main>

        <Footer />
        <FloatingWhatsApp />
    </div>
</template>

<script setup>
// Mengimpor komponen layout & floating button
import Navbar from "./Navbar.vue";
import Footer from "./Footer.vue";
import FloatingWhatsApp from "../Components/Common/FloatingWhatsApp.vue";
</script>
