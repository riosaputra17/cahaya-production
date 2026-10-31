<template>
    <MainLayout>
        <HeroSection />
        <MusicSection />
        <WeddingSection />
        <EventSection />
        <GallerySection />
        <FaqSection />
        <ContactSection />
    </MainLayout>
</template>

<script setup>
// Import Layout Utama
import MainLayout from "./Layouts/MainLayout.vue";

// Import Semua Section
import HeroSection from "./Components/Sections/HeroSection.vue";
import MusicSection from "./Components/Sections/MusicSection.vue";
import WeddingSection from "./Components/Sections/WeddingSection.vue";
import EventSection from "./Components/Sections/EventSection.vue";
import GallerySection from "./Components/Sections/GallerySection.vue";
import FaqSection from "./Components/Sections/FaqSection.vue";
import ContactSection from "./Components/Sections/ContactSection.vue";
</script>
