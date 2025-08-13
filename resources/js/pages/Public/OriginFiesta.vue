<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue'
import TopBar from './sections/TopBar.vue'
import MastHead from './sections/MastHead.vue'
import AgencyFooter from './sections/AgencyFooter.vue'
import StandardFooter from './sections/StandardFooter.vue'
import RightSideBar from './sections/RightSideBar.vue'
import TheMunicipalityNavBar from './sections/TheMunicipalityNavBar.vue'
import BackToTop from './sections/BackToTop.vue'


// Animation state management
const isVisible = ref(false)
const spanishVisible = ref(false)
const originsVisible = ref(false)
const patronVisible = ref(false)
const traditionsVisible = ref(false)
const modernVisible = ref(false)
const galleryVisible = ref(false)
const missionVisible = ref(false)
const heritageVisible = ref(false)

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
        if (target.classList.contains('origins-section')) originsVisible.value = true
        if (target.classList.contains('spanish-section')) spanishVisible.value = true
        if (target.classList.contains('patron-section')) patronVisible.value = true
        if (target.classList.contains('traditions-section')) traditionsVisible.value = true
        if (target.classList.contains('modern-section')) modernVisible.value = true
        if (target.classList.contains('gallery-section')) galleryVisible.value = true
        if (target.classList.contains('mission-section')) missionVisible.value = true
        if (target.classList.contains('heritage-section')) heritageVisible.value = true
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



// Fiesta gallery items
const fiestaGallery = [
  {
    src: '/images/Cultural-image1.webp',
    title: 'Traditional Dance Performance',
    description: 'Colorful traditional dances performed during the annual fiesta celebration',
    category: 'Cultural'
  },
  {
    src: '/images/Cultural-image2.jpg',
    title: 'Religious Procession',
    description: 'Solemn procession honoring our patron saint through the streets',
    category: 'Religious'
  },
  {
    src: '/images/Cultural-image3.jpg',
    title: 'Community Feast',
    description: 'Traditional community feast bringing families and neighbors together',
    category: 'Community'
  },
  {
    src: '/images/plaza.webp',
    title: 'Plaza Celebration',
    description: 'Grand celebration at the town plaza with music and festivities',
    category: 'Celebration'
  }
]
</script>

<template>
    <TopBar/>
    <MastHead/>
    <TheMunicipalityNavBar/>


    <!-- Fiesta Content Area -->
    <div class="py-16 bg-gradient-to-b from-gray-50 to-white">
        <div class="container mx-auto px-4">
            <div class="grid lg:grid-cols-4 gap-8">
                <!-- Main Content Area -->
                <div class="lg:col-span-3">
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <!-- Page Header -->
                        <div class="origins-section animate-section text-center mb-12">
                            <h1 class="text-4xl font-bold text-gray-900 mb-4" 
                                :class="[
                                'text-3xl font-bold text-gray-900 items-center transition-all duration-800 transform',
                                originsVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                ]">The Sacred Origins of Our Annual Fiesta</h1>

                                 <div class="w-24 h-1 bg-gradient-to-r from-purple-500 to-red-500 mx-auto mb-6" :class="[
                                'text-3xl font-bold text-gray-900 items-center transition-all duration-800 transform',
                                originsVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                ]"></div>

                            <p class="text-xl text-gray-600 leading-relaxed max-w-3xl mx-auto"
                                :class="[
                                'items-center transition-all duration-600 delay-200 transform',
                                originsVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                ]">
                                A journey through time exploring the deep-rooted traditions, spiritual significance, 
                                and cultural heritage that define our community's most cherished celebration.
                            </p>

                            
                        </div>

                        <!-- Hero Image -->
                        <div class="origins-section animate-section mb-12">
                            <div class=" mb-16 relative rounded-lg overflow-hidden shadow-xl" :class="[
                                'text-3xl font-bold text-gray-900 flex items-center transition-all duration-800 delay-400 transform',
                                originsVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                ]">
                                <img 
                                
                                    src="/images/Cultural-image1.webp" 
                                    alt="Traditional fiesta celebration" 
                                    class="w-full h-96 object-cover"
                                />
                                <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                                <div class="absolute bottom-6 left-6 text-white">
                                    <h3 class="text-2xl font-bold mb-2" >
                                        A Celebration of Faith and Community
                                    </h3>
                                    <p class="text-lg opacity-90" :class="[
                                        'items-center transition-all duration-800 delay-200 transform',
                                        originsVisible ? 'translate-y-0 opacity-100' : 'translate-y-12 opacity-0'
                                        ]">
                                        Centuries of tradition brought to life
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Spanish Colonial Origins -->
                        <div class="spanish-section animate-section mb-16">
                            <h2 :class="[
                                'text-3xl font-bold text-gray-900 mb-8 flex items-center transition-all duration-800 transform',
                                spanishVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                            ]">
                                <span class="inline-block w-1 h-8 bg-orange-600 mr-4"></span>
                                Spanish Colonial Origins (1600s - 1800s)
                            </h2>
                            
                            <div :class="[
                                'grid md:grid-cols-2 gap-8 mb-8 transition-all duration-800 delay-200 transform',
                                spanishVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                            ]">
                                <div>
                                    <img 
                                        src="/images/History-Image3.jpg" 
                                        alt="Spanish colonial church" 
                                        class="w-full h-64 object-cover rounded-lg shadow-md mb-4"
                                    />
                                    <p class="text-sm text-gray-500 text-center italic">The historic church where our fiesta traditions began</p>
                                </div>
                                <div class="flex flex-col justify-center">
                                    <p class="text-gray-700 leading-relaxed mb-6">
                                        Our fiesta tradition traces its roots back to the Spanish colonial period when Catholic missionaries 
                                        introduced the concept of patron saint celebrations to our indigenous community. The Spanish colonizers 
                                        brought with them the tradition of honoring patron saints through elaborate festivities that combined 
                                        religious devotion with community celebration.
                                    </p>
                                    <p class="text-gray-700 leading-relaxed">
                                        The first recorded fiesta in our municipality took place in 1672, when Spanish missionaries established 
                                        our patron saint and organized the inaugural celebration. This marked the beginning of a tradition that 
                                        would evolve and flourish for over three centuries, becoming the cornerstone of our community's 
                                        cultural identity.
                                    </p>
                                </div>
                            </div>

                            <div :class="[
                                'bg-orange-50 border-l-4 border-orange-500 p-6 rounded-r-lg transition-all duration-800 delay-400 transform',
                                spanishVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                            ]">
                                <h4 class="text-lg font-semibold text-orange-900 mb-3">Historical Foundation</h4>
                                <p class="text-orange-800">
                                    <strong>1672:</strong> The first official fiesta celebration was held in honor of our patron saint, 
                                    establishing a tradition that would unite our community for generations to come.
                                </p>
                            </div>
                        </div>

                        <!-- Patron Saint Section -->
                        <div class="patron-section animate-section mb-16">
                            <h2 :class="[
                                'text-3xl font-bold text-gray-900 mb-8 flex items-center transition-all duration-800 transform',
                                patronVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                            ]">
                                <span class="inline-block w-1 h-8 bg-blue-600 mr-4"></span>
                                Our Patron Saint and Religious Significance
                            </h2>
                            
                            <div :class="[
                                'grid md:grid-cols-3 gap-6 mb-8 transition-all duration-800 delay-300 transform',
                                patronVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                            ]">
                                <div class="md:col-span-2">
                                    <p class="text-gray-700 leading-relaxed mb-6">
                                        At the heart of our fiesta celebration is the veneration of our patron saint, whose intercession 
                                        and protection have been sought by our community for centuries. The choice of our patron saint 
                                        was not arbitrary but deeply meaningful, reflecting the spiritual needs and aspirations of our 
                                        early settlers and indigenous population.
                                    </p>
                                    <p class="text-gray-700 leading-relaxed mb-6">
                                        The annual fiesta serves as both a religious observance and a cultural celebration, honoring 
                                        our patron saint through novenas, processions, and special masses. These religious activities 
                                        form the spiritual foundation of our celebration, reminding us of our faith and the divine 
                                        protection that watches over our community.
                                    </p>
                                    <p class="text-gray-700 leading-relaxed">
                                        Over the centuries, countless miracles and answered prayers have been attributed to our patron 
                                        saint's intercession, strengthening the faith of our people and reinforcing the significance 
                                        of our annual celebration.
                                    </p>
                                </div>
                                <div>
                                    <img 
                                        src="/images/Cultural-image2.jpg" 
                                        alt="Religious procession" 
                                        class="w-full h-80 object-cover rounded-lg shadow-md mb-4"
                                    />
                                    <p class="text-sm text-gray-500 text-center italic">Annual procession honoring our patron saint</p>
                                </div>
                            </div>

                            <div :class="[
                                'grid md:grid-cols-2 gap-6 transition-all duration-800 delay-500 transform',
                                patronVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                            ]">
                                <div class="bg-blue-50 p-6 rounded-lg">
                                    <h4 class="text-lg font-semibold text-blue-900 mb-3">Religious Observances</h4>
                                    <ul class="text-blue-800 space-y-2">
                                        <li class="flex items-start">
                                            <span class="inline-block w-2 h-2 bg-blue-600 rounded-full mt-2 mr-3"></span>
                                            Nine-day novena leading to the feast day
                                        </li>
                                        <li class="flex items-start">
                                            <span class="inline-block w-2 h-2 bg-blue-600 rounded-full mt-2 mr-3"></span>
                                            Solemn high mass on the feast day
                                        </li>
                                        <li class="flex items-start">
                                            <span class="inline-block w-2 h-2 bg-blue-600 rounded-full mt-2 mr-3"></span>
                                            Grand procession through the town
                                        </li>
                                        <li class="flex items-start">
                                            <span class="inline-block w-2 h-2 bg-blue-600 rounded-full mt-2 mr-3"></span>
                                            Special prayers and thanksgiving ceremonies
                                        </li>
                                    </ul>
                                </div>
                                <div class="bg-gray-50 p-6 rounded-lg">
                                    <h4 class="text-lg font-semibold text-gray-900 mb-3">Spiritual Significance</h4>
                                    <p class="text-gray-700 text-sm leading-relaxed">
                                        Our fiesta represents more than just a celebration—it is a profound expression of our 
                                        community's faith, unity, and gratitude. Through this annual observance, we renew our 
                                        spiritual bonds and strengthen the ties that bind our community together.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Cultural Traditions -->
                        <div class="traditions-section animate-section mb-16">
                            <h2 :class="[
                                'text-3xl font-bold text-gray-900 mb-8 flex items-center transition-all duration-800 transform',
                                traditionsVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                            ]">
                                <span class="inline-block w-1 h-8 bg-green-600 mr-4"></span>
                                Cultural Traditions and Customs
                            </h2>
                            
                            <div :class="[
                                'grid md:grid-cols-2 gap-8 mb-8 transition-all duration-800 delay-400 transform',
                                traditionsVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                            ]">
                                <div class="flex flex-col justify-center">
                                    <p class="text-gray-700 leading-relaxed mb-6">
                                        Our fiesta celebration is a beautiful tapestry woven from indigenous customs, Spanish colonial 
                                        influences, and modern Filipino traditions. This unique blend creates a celebration that is 
                                        distinctly ours, reflecting the multicultural heritage that defines our community's identity.
                                    </p>
                                    <p class="text-gray-700 leading-relaxed mb-6">
                                        Traditional dances, music, and performances play a central role in our fiesta, with each 
                                        element carrying deep cultural significance. These artistic expressions serve as living 
                                        repositories of our history, passing down stories, values, and traditions from one 
                                        generation to the next.
                                    </p>
                                </div>
                                <div>
                                    <img 
                                        src="/images/Cultural-image3.jpg" 
                                        alt="Traditional fiesta preparations" 
                                        class="w-full h-64 object-cover rounded-lg shadow-md mb-4"
                                    />
                                    <p class="text-sm text-gray-500 text-center italic">Community preparing traditional fiesta delicacies</p>
                                </div>
                            </div>

                            <div :class="[
                                'grid md:grid-cols-3 gap-6 mb-8 transition-all duration-800 delay-600 transform',
                                traditionsVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                            ]">
                                <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-md">
                                    <div class="p-6">
                                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4">
                                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path>
                                            </svg>
                                        </div>
                                        <h4 class="font-semibold text-gray-900 mb-2">Traditional Music</h4>
                                        <p class="text-gray-600 text-sm">Folk songs and religious hymns passed down through generations.</p>
                                    </div>
                                </div>
                                <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-md">
                                    <div class="p-6">
                                        <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mb-4">
                                            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4V2a1 1 0 011-1h8a1 1 0 011 1v2"></path>
                                            </svg>
                                        </div>
                                        <h4 class="font-semibold text-gray-900 mb-2">Cultural Dances</h4>
                                        <p class="text-gray-600 text-sm">Colorful traditional dances that tell our heritage story.</p>
                                    </div>
                                </div>
                                <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-md">
                                    <div class="p-6">
                                        <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mb-4">
                                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13"></path>
                                            </svg>
                                        </div>
                                        <h4 class="font-semibold text-gray-900 mb-2">Traditional Cuisine</h4>
                                        <p class="text-gray-600 text-sm">Special dishes prepared only during fiesta time.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modern Celebrations -->
                        <div class="modern-section animate-section mb-16">
                            <h2 :class="[
                                'text-3xl font-bold text-gray-900 mb-8 flex items-center transition-all duration-800 transform',
                                modernVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                            ]">
                                <span class="inline-block w-1 h-8 bg-purple-600 mr-4"></span>
                                Modern Celebrations and Community Involvement
                            </h2>
                            
                            <p :class="[
                                'text-gray-700 leading-relaxed mb-8 transition-all duration-800 delay-200 transform',
                                modernVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                            ]">
                                While preserving our ancient traditions, our fiesta has evolved to embrace modern elements that 
                                enhance the celebration while maintaining its spiritual and cultural essence. Today's fiesta 
                                combines time-honored customs with contemporary activities that appeal to all generations.
                            </p>

                            <div :class="[
                                'grid md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8 transition-all duration-800 delay-400 transform',
                                modernVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                            ]">
                                <div class="bg-purple-50 p-4 rounded-lg text-center">
                                    <div class="text-2xl font-bold text-purple-600 mb-1">7</div>
                                    <p class="text-purple-800 text-sm font-medium">Days of Celebration</p>
                                </div>
                                <div class="bg-purple-50 p-4 rounded-lg text-center">
                                    <div class="text-2xl font-bold text-purple-600 mb-1">15+</div>
                                    <p class="text-purple-800 text-sm font-medium">Cultural Performances</p>
                                </div>
                                <div class="bg-purple-50 p-4 rounded-lg text-center">
                                    <div class="text-2xl font-bold text-purple-600 mb-1">50+</div>
                                    <p class="text-purple-800 text-sm font-medium">Food Vendors</p>
                                </div>
                                <div class="bg-purple-50 p-4 rounded-lg text-center">
                                    <div class="text-2xl font-bold text-purple-600 mb-1">1000+</div>
                                    <p class="text-purple-800 text-sm font-medium">Participants</p>
                                </div>
                            </div>

                            <div :class="[
                                'bg-gradient-to-r from-purple-50 to-pink-50 rounded-2xl p-8 border border-purple-100 transition-all duration-800 delay-600 transform',
                                modernVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                            ]">
                                <h4 class="text-lg font-semibold text-purple-900 mb-4">Community Unity Through Celebration</h4>
                                <p class="text-purple-800 leading-relaxed">
                                    Our annual fiesta serves as the great unifier of our community, bringing together people 
                                    of all ages, backgrounds, and walks of life in a shared celebration of faith, culture, 
                                    and heritage. It is during this time that our community spirit shines brightest.
                                </p>
                            </div>
                        </div>

                        <!-- Fiesta Gallery -->
                        <div class="gallery-section animate-section mb-16">
                            <h2 :class="[
                                'text-3xl font-bold text-gray-900 mb-8 flex items-center transition-all duration-800 transform',
                                galleryVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                            ]">
                                <span class="inline-block w-1 h-8 bg-red-600 mr-4"></span>
                                Fiesta Celebration Gallery
                            </h2>
                            
                            <div :class="[
                                'grid md:grid-cols-2 gap-8 transition-all duration-800 delay-600 transform',
                                galleryVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                            ]">
                                <div
                                    v-for="(item, index) in fiestaGallery"
                                    :key="index"
                                    :class="[
                                        'group relative overflow-hidden rounded-2xl shadow-xl transition-all duration-700 transform hover:scale-105',
                                        galleryVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                    ]"
                                    :style="{ transitionDelay: `${index * 200 + 800}ms` }"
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
                                            <h4 class="text-xl font-bold mb-2 group-hover:text-orange-200 transition-colors duration-300">
                                                {{ item.title }}
                                            </h4>
                                            <p class="text-gray-200 text-sm leading-relaxed opacity-90">
                                                {{ item.description }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="heritage-section animate-section mb-16">
                        <div :class="[
                            'text-center bg-gradient-to-r from-orange-50 to-red-50 p-8 rounded-lg transition-all duration-800 delay-600 transform',
                        heritageVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                            <h2 class="text-3xl font-bold text-gray-900 mb-6">Our Living Heritage</h2>
                            <p class="text-xl text-gray-700 leading-relaxed max-w-4xl mx-auto mb-6">
                                From its humble beginnings in the Spanish colonial era to the vibrant celebration it is today, 
                                our fiesta remains the beating heart of our community. It is a testament to our enduring faith, 
                                rich culture, and unbreakable bonds of fellowship.
                            </p>
                            <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                                As we continue to celebrate this sacred tradition, we honor our ancestors while creating 
                                new memories for future generations, ensuring that the spirit of our fiesta lives on forever.
                            </p>
                        </div>
                        </div>
                    </div>
                    </div>
                
                <!-- Right Sidebar -->
                    <div :class="[
                        'sticky top-8 transition-all duration-800 delay-700 transform',
                        isVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                    ]">
                    <RightSideBar />
                    </div>
                
            </div>
        </div>
    </div>
    
    <AgencyFooter/>
    <StandardFooter/>

    <BackToTop/>
 
</template>

<style scoped>
/* Custom animations */
@keyframes float {
  0%, 100% { transform: translateY(0px); }
  50% { transform: translateY(-10px); }
}

.animate-float {
  animation: float 3s ease-in-out infinite;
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