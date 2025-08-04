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
import { ref, onMounted, onUnmounted, defineProps, watch } from 'vue'

const props = defineProps({
  bannerImage1: {
    type: String,
    default: ''
  },
  bannerImage2: {
    type: String,
    default: ''
  },
  bannerImage3: {
    type: String,
    default: ''
  }
})

const currentSlide = ref(0)
let autoSlideTimer: number | null = null

interface Slide {
  id: number;
  image: string;
  title: string;
  subtitle: string;
}

const slides = ref<Slide[]>([])

const buildSlides = () => {
  const newSlides = []
  if (props.bannerImage1) {
    newSlides.push({
      id: 1,
      image: props.bannerImage1,
      title: 'Welcome to Camarines Sur',
      subtitle: 'Discover the beauty of our province'
    })
  }
  if (props.bannerImage2) {
    newSlides.push({
      id: 2,
      image: props.bannerImage2,
      title: 'Progressive Development',
      subtitle: 'Building a better future for our community'
    })
  }
  if (props.bannerImage3) {
    newSlides.push({
      id: 3,
      image: props.bannerImage3,
      title: 'Rich Culture & Heritage',
      subtitle: 'Experience our local traditions and history'
    })
  }
  slides.value = newSlides
}

watch(() => [props.bannerImage1, props.bannerImage2, props.bannerImage3], () => {
  buildSlides()
}, { immediate: true })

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