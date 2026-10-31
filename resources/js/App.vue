<template>
    <MainLayout>
        <HeroSection :customSlides="landingData.hero_slides" />
        <MusicSection
            :customPackages="landingData.music_packages"
            :adminPhone="adminWhatsappNumber"
        />
        <WeddingSection
            :customPackages="landingData.wedding_packages"
            :adminPhone="adminWhatsappNumber"
        />
        <EventSection :customEvents="landingData.portfolio_events" />
        <GallerySection
            :customVideos="landingData.gallery_videos"
            :customPhotos="landingData.gallery_photos"
        />
        <FaqSection :customFaqs="landingData.faqs" />
        <ContactSection
            :customSettings="landingData.settings"
            :adminPhone="adminWhatsappNumber"
        />
    </MainLayout>
</template>

<script setup>
// Import Composable Data Dinamis
import { useLandingData } from "./Composables/useLandingData";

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

const { landingData, adminWhatsappNumber } = useLandingData();
</script>
