<script setup lang="ts">
import { ref, onMounted } from 'vue'
import TopBar from './sections/TopBar.vue'
import MastHead from './sections/MastHead.vue'
import TheMunicipalityNavBar from './sections/TheMunicipalityNavBar.vue'
import RightSideBar from './sections/RightSideBar.vue'

// Animation state management
const isVisible = ref(false)
const heroVisible = ref(false)
const missionVisible = ref(false)
const aboutVisible = ref(false)
const galleryVisible = ref(false)

// Intersection Observer for scroll animations
onMounted(() => {
  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
  }

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        const target = entry.target as HTMLElement
        if (target.classList.contains('hero-section')) heroVisible.value = true
        if (target.classList.contains('mission-section')) missionVisible.value = true
        if (target.classList.contains('about-section')) aboutVisible.value = true
        if (target.classList.contains('gallery-section')) galleryVisible.value = true
      }
    })
  }, observerOptions)

  // Observe sections after component mounts
  setTimeout(() => {
    const sections = document.querySelectorAll('.animate-section')
    sections.forEach(section => observer.observe(section))
    isVisible.value = true
  }, 100)
})

// Gallery items data
const galleryItems = [
  {
    src: '/images/Munispyo2.jpg',
    title: 'Municipal Hall',
    description: 'The heart of our local government operations',
    category: 'Government'
  },
  {
    src: '/images/MultiPurposeHall.webp',
    title: 'Community Center',
    description: 'Where our community gathers for events and celebrations',
    category: 'Community'
  },
  {
    src: '/images/publicMarket.jpg',
    title: 'Public Market',
    description: 'The bustling center of commerce and trade',
    category: 'Commerce'
  },
  {
    src: '/images/plaza.webp',
    title: 'Town Plaza',
    description: 'A peaceful place for recreation and community events',
    category: 'Recreation'
  }
]
</script>

<template>
  <TopBar />
  <MastHead />
  <TheMunicipalityNavBar />

  <!-- Enhanced Hero Section -->
  <div class="relative overflow-hidden bg-gradient-to-br from-blue-900 via-blue-800 to-indigo-900">
    <!-- Animated Background Pattern -->
    <div class="absolute inset-0 opacity-10">
      <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white to-transparent transform -skew-y-12 animate-pulse"></div>
    </div>
    
    <!-- Floating Elements -->
    <div class="absolute top-20 left-10 w-20 h-20 bg-blue-400 rounded-full opacity-20 animate-bounce" style="animation-delay: 0s;"></div>
    <div class="absolute top-40 right-20 w-16 h-16 bg-indigo-400 rounded-full opacity-20 animate-bounce" style="animation-delay: 1s;"></div>
    <div class="absolute bottom-20 left-1/4 w-12 h-12 bg-purple-400 rounded-full opacity-20 animate-bounce" style="animation-delay: 2s;"></div>

    <div class="hero-section animate-section relative py-24 px-4">
      <div class="container mx-auto text-center">
        <div class="max-w-4xl mx-auto">
          <h1 :class="[
            'text-5xl md:text-7xl font-bold text-white mb-6 transition-all duration-1000 transform',
            heroVisible ? 'translate-y-0 opacity-100' : 'translate-y-10 opacity-0'
          ]">
            <span class="bg-gradient-to-r from-blue-200 to-purple-200 bg-clip-text text-transparent">
              Welcome to Our
            </span>
            <br>
            <span class="text-white">Municipality</span>
          </h1>
          
          <p :class="[
            'text-xl md:text-2xl text-blue-100 mb-8 leading-relaxed transition-all duration-1000 delay-300 transform',
            heroVisible ? 'translate-y-0 opacity-100' : 'translate-y-10 opacity-0'
          ]">
            Discover the heart of our community where tradition meets progress, 
            and every citizen's voice matters in shaping our shared future.
          </p>

          <div :class="[
            'flex flex-col sm:flex-row gap-4 justify-center transition-all duration-1000 delay-500 transform',
            heroVisible ? 'translate-y-0 opacity-100' : 'translate-y-10 opacity-0'
          ]">
            <button class="px-8 py-4 bg-gradient-to-r from-blue-500 to-purple-600 text-white font-semibold rounded-full hover:from-blue-600 hover:to-purple-700 transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl">
              Explore Our Services
            </button>
            <button class="px-8 py-4 border-2 border-white text-white font-semibold rounded-full hover:bg-white hover:text-blue-900 transition-all duration-300 backdrop-blur-sm">
              Learn Our History
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Content Section -->
  <div class="py-20 bg-gradient-to-b from-gray-50 to-white">
    <div class="container mx-auto px-4">
      <div class="grid lg:grid-cols-3 gap-12">
        <!-- Main Content (2 columns) -->
        <div class="lg:col-span-2 space-y-16">
          
          <!-- Enhanced Mission and Vision -->
          <div class="mission-section animate-section">
            <div class="text-center mb-12">
              <h2 :class="[
                'text-4xl font-bold text-gray-900 mb-4 transition-all duration-800 transform',
                missionVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
              ]">
                Our Foundation
              </h2>
              <div :class="[
                'w-24 h-1 bg-gradient-to-r from-blue-500 to-purple-500 mx-auto transition-all duration-800 delay-200 transform',
                missionVisible ? 'scale-x-100 opacity-100' : 'scale-x-0 opacity-0'
              ]"></div>
            </div>

            <div class="grid md:grid-cols-2 gap-8">
              <!-- Mission Card -->
              <div :class="[
                'group relative overflow-hidden rounded-2xl transition-all duration-700 delay-300 transform hover:scale-105',
                missionVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
              ]">
                <div class="absolute inset-0 bg-gradient-to-br from-blue-500 to-blue-700 opacity-90"></div>
                <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-10 transition-opacity duration-300"></div>
                
                <!-- Glassmorphism overlay -->
                <div class="relative backdrop-blur-sm bg-white/10 border border-white/20 rounded-2xl p-8 h-full">
                  <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mr-4">
                      <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                      </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white">Our Mission</h3>
                  </div>
                  
                  <p class="text-blue-50 leading-relaxed text-lg">
                    To provide excellent public service and promote sustainable development for a progressive 
                    and resilient community, ensuring the welfare and prosperity of all our constituents.
                  </p>

                  <!-- Decorative elements -->
                  <div class="absolute top-4 right-4 w-20 h-20 border border-white/20 rounded-full opacity-50"></div>
                  <div class="absolute bottom-4 left-4 w-16 h-16 border border-white/20 rounded-full opacity-30"></div>
                </div>
              </div>
              
              <!-- Vision Card -->
              <div :class="[
                'group relative overflow-hidden rounded-2xl transition-all duration-700 delay-500 transform hover:scale-105',
                missionVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
              ]">
                <div class="absolute inset-0 bg-gradient-to-br from-green-500 to-emerald-700 opacity-90"></div>
                <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-10 transition-opacity duration-300"></div>
                
                <!-- Glassmorphism overlay -->
                <div class="relative backdrop-blur-sm bg-white/10 border border-white/20 rounded-2xl p-8 h-full">
                  <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mr-4">
                      <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                      </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white">Our Vision</h3>
                  </div>
                  
                  <p class="text-green-50 leading-relaxed text-lg">
                    A model municipality known for good governance, economic prosperity, environmental 
                    sustainability, and inclusive growth that uplifts the quality of life for all residents.
                  </p>

                  <!-- Decorative elements -->
                  <div class="absolute top-4 right-4 w-20 h-20 border border-white/20 rounded-full opacity-50"></div>
                  <div class="absolute bottom-4 left-4 w-16 h-16 border border-white/20 rounded-full opacity-30"></div>
                </div>
              </div>
            </div>
          </div>

          <!-- Enhanced About Section -->
          <div class="about-section animate-section">
            <div :class="[
              'transition-all duration-800 transform',
              aboutVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
            ]">
              <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">About Our Municipality</h2>
                <div class="w-24 h-1 bg-gradient-to-r from-purple-500 to-pink-500 mx-auto mb-6"></div>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                  Discover the rich heritage and vibrant community that makes our municipality a special place to call home.
                </p>
              </div>

              <div class="bg-white rounded-3xl shadow-2xl p-8 md:p-12 relative overflow-hidden">
                <!-- Background decoration -->
                <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-bl from-purple-100 to-transparent rounded-full opacity-50 -mr-32 -mt-32"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-gradient-to-tr from-blue-100 to-transparent rounded-full opacity-50 -ml-24 -mb-24"></div>

                <div class="relative prose max-w-none">
                  <div class="grid md:grid-cols-2 gap-8 items-center mb-8">
                    <div>
                      <p class="text-lg text-gray-700 leading-relaxed mb-6">
                        The Municipality of Camarines Sur is a vibrant and progressive local government unit 
                        located in the heart of the Bicol Region. Our municipality is blessed with rich natural 
                        resources, a diverse cultural heritage, and a warm, hospitable community.
                      </p>
                      <p class="text-lg text-gray-700 leading-relaxed">
                        We are committed to fostering sustainable development while preserving our unique traditions 
                        and cultural identity. Our local government works tirelessly to provide efficient public 
                        services, promote economic growth, and ensure the well-being of all our constituents.
                      </p>
                    </div>
                    <div class="relative">
                      <div class="aspect-w-4 aspect-h-3 rounded-2xl overflow-hidden shadow-xl">
                        <img 
                          src="/images/Munispyo2.jpg" 
                          alt="Municipality Overview" 
                          class="w-full h-64 object-cover transform hover:scale-110 transition-transform duration-700"
                        />
                      </div>
                      <div class="absolute -bottom-4 -right-4 w-24 h-24 bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl opacity-80 blur-xl"></div>
                    </div>
                  </div>

                  <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-2xl p-8 border border-blue-100">
                    <p class="text-lg text-gray-700 leading-relaxed text-center italic">
                      "Through collaborative governance and community participation, we strive to create a 
                      municipality that serves as a model of excellence in local governance and sustainable 
                      development."
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Enhanced Image Gallery -->
          <div class="gallery-section animate-section">
            <div :class="[
              'transition-all duration-800 transform',
              galleryVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
            ]">
              <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Municipality Gallery</h2>
                <div class="w-24 h-1 bg-gradient-to-r from-orange-500 to-red-500 mx-auto mb-6"></div>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                  Explore the beautiful landmarks and facilities that define our community
                </p>
              </div>

              <div class="grid md:grid-cols-2 gap-8">
                <div 
                  v-for="(item, index) in galleryItems" 
                  :key="index"
                  :class="[
                    'group relative overflow-hidden rounded-2xl shadow-xl transition-all duration-700 transform hover:scale-105 hover:-rotate-1',
                    galleryVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                  ]"
                  :style="{ transitionDelay: `${index * 200 + 600}ms` }"
                >
                  <!-- Image Container -->
                  <div class="relative aspect-w-16 aspect-h-12 overflow-hidden">
                    <img 
                      :src="item.src" 
                      :alt="item.title" 
                      class="w-full h-72 object-cover transition-transform duration-700 group-hover:scale-110"
                      onerror="this.src='/images/placeholder-seal.jpg'"
                    />
                    
                    <!-- Gradient Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent opacity-60 group-hover:opacity-80 transition-opacity duration-300"></div>
                    
                    <!-- Category Badge -->
                    <div class="absolute top-4 left-4 px-3 py-1 bg-white/20 backdrop-blur-sm rounded-full text-white text-sm font-medium border border-white/30">
                      {{ item.category }}
                    </div>

                    <!-- Content Overlay -->
                    <div class="absolute bottom-0 left-0 right-0 p-6 text-white transform translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                      <h4 class="text-xl font-bold mb-2 group-hover:text-blue-200 transition-colors duration-300">
                        {{ item.title }}
                      </h4>
                      <p class="text-gray-200 text-sm leading-relaxed opacity-90">
                        {{ item.description }}
                      </p>
                    </div>

                    <!-- Hover Effect Icon -->
                    <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 opacity-0 group-hover:opacity-100 transition-all duration-300 scale-75 group-hover:scale-100">
                      <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center border border-white/30">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                      </div>
                    </div>
                  </div>

                  <!-- Decorative Elements -->
                  <div class="absolute -top-2 -right-2 w-8 h-8 bg-gradient-to-br from-blue-400 to-purple-500 rounded-full opacity-0 group-hover:opacity-70 transition-opacity duration-300 blur-sm"></div>
                  <div class="absolute -bottom-2 -left-2 w-6 h-6 bg-gradient-to-br from-orange-400 to-red-500 rounded-full opacity-0 group-hover:opacity-70 transition-opacity duration-300 blur-sm"></div>
                </div>
              </div>

              <!-- Gallery Stats -->
              <div class="mt-12 grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="text-center p-6 bg-white rounded-2xl shadow-lg hover:shadow-xl transition-shadow duration-300">
                  <div class="text-3xl font-bold text-blue-600 mb-2">4</div>
                  <div class="text-gray-600 text-sm">Key Locations</div>
                </div>
                <div class="text-center p-6 bg-white rounded-2xl shadow-lg hover:shadow-xl transition-shadow duration-300">
                  <div class="text-3xl font-bold text-green-600 mb-2">15+</div>
                  <div class="text-gray-600 text-sm">Barangays</div>
                </div>
                <div class="text-center p-6 bg-white rounded-2xl shadow-lg hover:shadow-xl transition-shadow duration-300">
                  <div class="text-3xl font-bold text-purple-600 mb-2">50+</div>
                  <div class="text-gray-600 text-sm">Services</div>
                </div>
                <div class="text-center p-6 bg-white rounded-2xl shadow-lg hover:shadow-xl transition-shadow duration-300">
                  <div class="text-3xl font-bold text-orange-600 mb-2">24/7</div>
                  <div class="text-gray-600 text-sm">Support</div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Enhanced Right Sidebar -->
        <div class="lg:col-span-1">
          <div :class="[
            'sticky top-8 transition-all duration-800 delay-700 transform',
            isVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
          ]">
            <RightSideBar />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
/* Custom animations */
@keyframes float {
  0%, 100% { transform: translateY(0px); }
  50% { transform: translateY(-10px); }
}

@keyframes pulse-glow {
  0%, 100% { box-shadow: 0 0 20px rgba(59, 130, 246, 0.3); }
  50% { box-shadow: 0 0 40px rgba(59, 130, 246, 0.6); }
}

.animate-float {
  animation: float 3s ease-in-out infinite;
}

.animate-pulse-glow {
  animation: pulse-glow 2s ease-in-out infinite;
}

/* Glassmorphism effects */
.backdrop-blur-sm {
  backdrop-filter: blur(8px);
}

/* Smooth scrolling */
html {
  scroll-behavior: smooth;
}

/* Custom gradient text */
.bg-clip-text {
  -webkit-background-clip: text;
  background-clip: text;
}

/* Enhanced hover effects */
.group:hover .group-hover\:scale-110 {
  transform: scale(1.1);
}

.group:hover .group-hover\:opacity-100 {
  opacity: 1;
}

.group:hover .group-hover\:translate-y-0 {
  transform: translateY(0);
}

/* Responsive improvements */
@media (max-width: 768px) {
  .text-5xl {
    font-size: 2.5rem;
  }
  
  .text-7xl {
    font-size: 3.5rem;
  }
}
</style>