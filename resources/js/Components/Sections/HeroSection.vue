<template>
    <section
        id="home"
        class="relative min-h-screen w-full overflow-hidden bg-black pt-20"
    >
        <!-- Area Latar Belakang (Carousel) -->
        <div class="absolute inset-0 z-0">
            <transition-group
                name="slide-side"
                tag="div"
                class="relative w-full h-full"
            >
                <div
                    v-for="(slide, index) in activeSlidesData"
                    :key="slide.id"
                    v-show="index === currentSlideIndex"
                    class="absolute inset-0 w-full h-full"
                >
                    <img
                        :src="slide.backgroundImage"
                        :alt="slide.title"
                        class="w-full h-full object-cover"
                    />
                    <div class="absolute inset-0 bg-black/50"></div>
                </div>
            </transition-group>
        </div>

        <!-- AREA KONTEN & NAVIGASI -->
        <div class="absolute bottom-12 md:bottom-30 left-0 w-full z-10">
            <div
                class="w-full px-4 md:px-8 flex flex-col md:flex-row justify-between items-end gap-10"
            >
                <!-- BAGIAN KIRI: Teks & Tombol -->
                <transition name="slide-up" mode="out-in">
                    <div
                        v-if="activeSlide"
                        :key="currentSlideIndex"
                        class="max-w-xl text-left w-full"
                    >
                        <h1
                            class="text-3xl md:text-5xl font-bold mb-4 tracking-tight leading-tight text-white drop-shadow-md"
                        >
                            {{ activeSlide.title }}
                        </h1>
                        <p
                            class="text-base md:text-lg text-gray-200 mb-8 max-w-md leading-relaxed drop-shadow-sm font-light"
                        >
                            {{ activeSlide.description }}
                        </p>

                        <!-- TOMBOL CTA DIAGONAL SWIPE DENGAN ANCHOR AKTIF -->
                        <div class="flex flex-row gap-3 mt-4">
                            <a
                                :href="activeSlide.button1Link"
                                class="relative z-10 overflow-hidden rounded-full border border-red-600 px-4 md:px-8 py-2 md:py-3 text-xs md:text-base font-bold uppercase tracking-widest text-white transition-colors duration-500 hover:text-white shadow-lg before:absolute before:top-0 before:-left-10 before:-z-10 before:h-full before:w-0 before:-skew-x-[45deg] before:bg-red-600 before:transition-all before:duration-700 hover:before:w-[160%] w-1/2 md:w-auto text-center flex items-center justify-center cursor-pointer"
                            >
                                {{ activeSlide.button1Text }}
                            </a>

                            <a
                                :href="activeSlide.button2Link"
                                class="relative z-10 overflow-hidden rounded-full border border-gray-300 px-4 md:px-8 py-2 md:py-3 text-xs md:text-base font-bold uppercase tracking-widest text-gray-300 transition-colors duration-500 hover:text-gray-900 shadow-lg before:absolute before:top-0 before:-left-10 before:-z-10 before:h-full before:w-0 before:-skew-x-[45deg] before:bg-gray-300 before:transition-all before:duration-700 hover:before:w-[160%] w-1/2 md:w-auto text-center flex items-center justify-center cursor-pointer"
                            >
                                {{ activeSlide.button2Text }}
                            </a>
                        </div>
                    </div>
                </transition>

                <!-- BAGIAN KANAN: Thumbnail -->
                <div class="flex items-center gap-4 pb-2 md:pb-0">
                    <button
                        v-for="(slide, index) in activeSlidesData"
                        :key="'thumb-' + slide.id"
                        @click="manualGoToSlide(index)"
                        class="relative w-20 h-14 md:w-24 md:h-16 lg:w-32 lg:h-20 rounded-xl overflow-hidden shadow-2xl border-2 transition-all duration-500"
                        :class="[
                            index === currentSlideIndex
                                ? 'border-white ring-4 ring-white/30 scale-105'
                                : 'border-gray-500 opacity-60 hover:opacity-100 hover:border-white',
                        ]"
                    >
                        <img
                            :src="slide.thumbnailImage"
                            class="w-full h-full object-cover"
                        />
                        <div
                            v-if="index === currentSlideIndex"
                            class="absolute bottom-0 left-0 h-1 bg-white transition-all duration-[7000ms] ease-linear w-full"
                        ></div>
                    </button>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from "vue";

const props = defineProps({
    customSlides: {
        type: Array,
        default: () => [],
    },
});

const defaultSlides = [
    {
        id: 1,
        title: "Cahaya Production: Your Sound, Your Moment",
        description:
            "Bekerja sama dengan produser dan musisi terbaik untuk menghadirkan kualitas audio premium di setiap acara Anda.",
        button1Text: "Layanan Musik",
        button1Link: "#music",
        button2Text: "Portofolio Event",
        button2Link: "#event",
        backgroundImage: "/img/slide.png",
        thumbnailImage: "/img/slide.png",
    },
    {
        id: 2,
        title: "Elegant Weddings by Cahaya",
        description:
            "Ciptakan simfoni cinta yang tak terlupakan dengan layanan perencanaan dan hiburan pernikahan eksklusif kami.",
        button1Text: "Paket Wedding",
        button1Link: "#wedding",
        button2Text: "Galeri Foto",
        button2Link: "#gallery",
        backgroundImage: "/img/slide2.png",
        thumbnailImage: "/img/slide2.png",
    },
    {
        id: 3,
        title: "Capture Every Precious Memory",
        description:
            "Layanan dokumentasi foto dan video profesional untuk mengabadikan setiap detik kebahagiaan Anda.",
        button1Text: "Galeri Foto",
        button1Link: "#gallery",
        button2Text: "Hubungi Kami",
        button2Link: "#contact",
        backgroundImage: "/img/slide3.png",
        thumbnailImage: "/img/slide3.png",
    },
];

const activeSlidesData = computed(() => {
    if (props.customSlides && props.customSlides.length > 0) {
        return props.customSlides.map((slide) => {
            const formatImg = (url) => {
                if (!url) return "/img/slide.png";
                if (url.startsWith("http") || url.startsWith("/")) return url;
                return `/storage/${url}`;
            };
            return {
                id: slide.id,
                title: slide.title,
                description: slide.description,
                button1Text: slide.button1_text,
                button1Link: slide.button1_link,
                button2Text: slide.button2_text,
                button2Link: slide.button2_link,
                backgroundImage: formatImg(slide.bg_image),
                thumbnailImage: formatImg(slide.thumbnail_image || slide.bg_image),
            };
        });
    }
    return defaultSlides;
});

const currentSlideIndex = ref(0);
const activeSlide = computed(
    () => activeSlidesData.value[currentSlideIndex.value] || activeSlidesData.value[0],
);
let timer = null;

const nextSlide = () => {
    if (activeSlidesData.value.length === 0) return;
    currentSlideIndex.value = (currentSlideIndex.value + 1) % activeSlidesData.value.length;
};

const manualGoToSlide = (index) => {
    currentSlideIndex.value = index;
    resetTimer();
};

const startTimer = () => {
    timer = setInterval(nextSlide, 7000);
};

const resetTimer = () => {
    clearInterval(timer);
    startTimer();
};

onMounted(() => {
    startTimer();
});

onUnmounted(() => {
    clearInterval(timer);
});
</script>

<style scoped>
.slide-side-enter-active,
.slide-side-leave-active {
    transition: all 0.8s ease-in-out;
}
.slide-side-enter-from {
    transform: translateX(100%);
}
.slide-side-leave-to {
    transform: translateX(-100%);
}
.slide-up-enter-active,
.slide-up-leave-active {
    transition: all 0.6s ease-out;
}
.slide-up-enter-from {
    opacity: 0;
    transform: translateY(20px);
}
.slide-up-leave-to {
    opacity: 0;
    transform: translateY(-20px);
}
</style>
