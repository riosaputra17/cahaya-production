import { ref, onMounted, computed } from "vue";
import axios from "axios";

export function useLandingData() {
    const landingData = ref({
        hero_slides: [],
        music_packages: [],
        wedding_packages: [],
        portfolio_events: [],
        gallery_videos: [],
        gallery_photos: [],
        faqs: [],
        settings: null,
    });

    const isLoading = ref(true);
    const hasError = ref(false);

    const fetchLandingData = async () => {
        try {
            isLoading.value = true;
            const response = await axios.get("/api/v1/landing-data");
            if (response.data && response.data.status === "success") {
                landingData.value = response.data.data;
            }
        } catch (error) {
            console.warn("Using fallback landing data:", error);
            hasError.value = true;
        } finally {
            isLoading.value = false;
        }
    };

    onMounted(() => {
        fetchLandingData();
    });

    const adminWhatsappNumber = computed(() => {
        return (
            landingData.value.settings?.admin_whatsapp_number || "6281234567890"
        );
    });

    return {
        landingData,
        isLoading,
        hasError,
        fetchLandingData,
        adminWhatsappNumber,
    };
}
