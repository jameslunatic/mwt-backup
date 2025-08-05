<template>
    <div class="Banner">
        
                <!-- 3. Banner - 460px height with slideshow -->
                <div class="h-[460px] relative overflow-hidden">
            <div class="relative h-full">
                <div 
                    v-for="(slide, index) in slides" 
                    :key="slide.id"
                    class="absolute inset-0 transition-opacity duration-1000"
                    :class="index === currentSlide ? 'opacity-100' : 'opacity-0'"
                >
                    <img 
                        :src="slide.image" 
                        :alt="slide.title"
                        class="w-full h-full object-cover"
                    />
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="text-center text-white">
                            <h2 class="text-5xl font-bold mb-4">{{ slide.title }}</h2>
                            <p class="text-xl">{{ slide.subtitle }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Slideshow Controls -->
            <button 
                @click="prevSlide"
                class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-white bg-opacity-80 hover:bg-opacity-100 p-2 rounded-full"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </button>
            <button 
                @click="nextSlide"
                class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-white bg-opacity-80 hover:bg-opacity-100 p-2 rounded-full"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </button>
            
            <!-- Slide Indicators -->
            <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2">
                <button 
                    v-for="(slide, index) in slides" 
                    :key="slide.id"
                    @click="goToSlide(index)"
                    class="w-3 h-3 rounded-full transition-colors"
                    :class="index === currentSlide ? 'bg-white' : 'bg-white bg-opacity-50'"
                ></button>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, onMounted, onUnmounted, computed } from 'vue'
import { usePage } from '@inertiajs/vue3'

const page = usePage()
const siteSettings = page.props.siteSettings || {}

const currentSlide = ref(0)
let autoSlideTimer: number | null = null

// Dynamic slides based on site settings
const slides = computed(() => [
    {
        id: 1,
        image: siteSettings.banner_image_1 || '/images/Munispyo2.jpg',
        title: siteSettings.banner_slide_1_title || 'Welcome to Camarines Sur',
        subtitle: siteSettings.banner_slide_1_subtitle || 'Discover the beauty of our province'
    },
    {
        id: 2,
        image: siteSettings.banner_image_2 || '/images/Museum.jpg',
        title: siteSettings.banner_slide_2_title || 'Progressive Development',
        subtitle: siteSettings.banner_slide_2_subtitle || 'Building a better future for our community'
    },
    {
        id: 3,
        image: siteSettings.banner_image_3 || '/images/dagat.jpg',
        title: siteSettings.banner_slide_3_title || 'Rich Culture & Heritage',
        subtitle: siteSettings.banner_slide_3_subtitle || 'Experience our local traditions and history'
    }
])

const nextSlide = () => {
    currentSlide.value = (currentSlide.value + 1) % slides.value.length
}

const prevSlide = () => {
    currentSlide.value = currentSlide.value === 0 
        ? slides.value.length - 1 
        : currentSlide.value - 1
}

const goToSlide = (index: number) => {
    currentSlide.value = index
}

const startAutoSlide = () => {
    autoSlideTimer = setInterval(() => {
        nextSlide()
    }, 5000) // Change slide every 5 seconds
}

const stopAutoSlide = () => {
    if (autoSlideTimer) {
        clearInterval(autoSlideTimer)
        autoSlideTimer = null
    }
}

onMounted(() => {
    startAutoSlide()
})

onUnmounted(() => {
    stopAutoSlide()
})
</script>

<style scoped>
.font-cinzel {
    font-family: 'Cinzel', serif;
}
</style> 