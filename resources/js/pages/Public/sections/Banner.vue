<template>
    <div class="Banner">
        <!-- 3. Banner - 460px height with slideshow -->
        <div class="relative h-[460px] overflow-hidden">
            <div class="relative h-full">
                <div
                    v-for="(slide, index) in slides"
                    :key="slide.id"
                    class="absolute inset-0 transition-opacity duration-1000"
                    :class="index === currentSlide ? 'opacity-100' : 'opacity-0'"
                >
                    <img :src="slide.image" :alt="slide.title" class="h-full w-full object-cover" />
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="text-center text-white">
                            <h2 class="mb-4 text-5xl font-bold">{{ slide.title }}</h2>
                            <p class="text-xl">{{ slide.subtitle }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slideshow Controls -->
            <button
                @click="prevSlide"
                class="bg-opacity-80 hover:bg-opacity-100 absolute top-1/2 left-4 -translate-y-1/2 transform rounded-full bg-white p-2"
            >
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </button>
            <button
                @click="nextSlide"
                class="bg-opacity-80 hover:bg-opacity-100 absolute top-1/2 right-4 -translate-y-1/2 transform rounded-full bg-white p-2"
            >
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </button>

            <!-- Slide Indicators -->
            <div class="absolute bottom-4 left-1/2 flex -translate-x-1/2 transform space-x-2">
                <button
                    v-for="(slide, index) in slides"
                    :key="slide.id"
                    @click="goToSlide(index)"
                    class="h-3 w-3 rounded-full transition-colors"
                    :class="index === currentSlide ? 'bg-white' : 'bg-opacity-50 bg-white'"
                ></button>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { computed, onMounted, onUnmounted, ref } from 'vue';

const page = usePage();
const siteSettings: any = (page.props.siteSettings || page.props.settings) || {};

const currentSlide = ref(0);
let autoSlideTimer: number | null = null;

// Dynamic slides based on site settings
const slides = computed(() => [
    {
        id: 1,
        image: siteSettings.banner_image_1, //|| '/images/Munispyo2.jpg',
        title: siteSettings.banner_slide_1_title, //|| 'Welcome to Camarines Sur',
        subtitle: siteSettings.banner_slide_1_subtitle, // || 'Discover the beauty of our province',
    },
    {
        id: 2,
        image: siteSettings.banner_image_2, // || '/images/Museum.jpg',
        title: siteSettings.banner_slide_2_title, // || 'Progressive Development',
        subtitle: siteSettings.banner_slide_2_subtitle, // || 'Building a better future for our community',
    },
    {
        id: 3,
        image: siteSettings.banner_image_3, // || '/images/dagat.jpg',
        title: siteSettings.banner_slide_3_title, // || 'Rich Culture & Heritage',
        subtitle: siteSettings.banner_slide_3_subtitle, // || 'Experience our local traditions and history',
    },
]);

const nextSlide = () => {
    const len = slides.value.length;
    if (!len) return;
    currentSlide.value = (currentSlide.value + 1) % len;
};

const prevSlide = () => {
    const len = slides.value.length;
    if (!len) return;
    currentSlide.value = currentSlide.value === 0 ? len - 1 : currentSlide.value - 1;
};

const goToSlide = (index: number) => {
    currentSlide.value = index;
};

const startAutoSlide = () => {
    autoSlideTimer = setInterval(() => {
        nextSlide();
    }, 5000); // Change slide every 5 seconds
};

const stopAutoSlide = () => {
    if (autoSlideTimer) {
        clearInterval(autoSlideTimer);
        autoSlideTimer = null;
    }
};

onMounted(() => {
    startAutoSlide();
});

onUnmounted(() => {
    stopAutoSlide();
});
</script>

<style scoped>
.font-cinzel {
    font-family: 'Cinzel', serif;
}
</style>
