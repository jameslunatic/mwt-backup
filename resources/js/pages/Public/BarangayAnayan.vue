<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue';
import TopBar from './sections/TopBar.vue';
import MastHead from './sections/MastHead.vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import StandardFooter from './sections/StandardFooter.vue';
import RightSideBar from './sections/RightSideBar.vue';
import MunicipalityMap from './sections/MunicipalityMap.vue';
import BackToTop from './sections/BackToTop.vue';
import { Link } from '@inertiajs/vue3';
import BarangayNavBar from './sections/BarangayNavBar.vue';

// Animation state management
const isVisible = ref(false)
const headerVisible = ref(false)
const imageVisible = ref(false)
const BarangayTitleVisible = ref(false)
const SKTitleVisible = ref(false)
const KapitanVisible = ref(false)
const CouncilRow1Visible = ref(false)
const CouncilRow2Visible = ref(false)
const CouncilRow3Visible = ref(false)
const ChairmanVisible = ref(false)
const SKRow1Visible = ref(false)
const SKRow2Visible = ref(false)
const SKRow3Visible = ref(false)
const showBackToTop = ref(false)

const mobileMenuOpen = ref(false);
const toggleMobileMenu = () => {
  mobileMenuOpen.value = !mobileMenuOpen.value;
};

const handleScroll = () => {
  if (window.scrollY > 400) {
    showBackToTop.value = true
  } else {
    showBackToTop.value = false
  }
}

const scrollToTop = () => {
  window.scrollTo({ top: 0, behavior: 'smooth' })
}


// Intersection Observer for scroll animations
onMounted(() => {
    window.addEventListener('scroll', handleScroll)

const observerOptions = {
  threshold: 0.1,
  rootMargin: '0px 0px -50px 0px'
  }

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        const target = entry.target as HTMLElement
        if (target.classList.contains('header-section')) headerVisible.value = true
        if (target.classList.contains('image-section')) imageVisible.value = true
        if (target.classList.contains('BarangayTitleVisible-section')) BarangayTitleVisible.value = true
        if (target.classList.contains('SKtitle-section')) SKTitleVisible.value = true
        if (target.classList.contains('Kapitan-section')) KapitanVisible.value = true
        if (target.classList.contains('CouncilRow1Visible-section')) CouncilRow1Visible.value = true
        if (target.classList.contains('CouncilRow2Visible-section')) CouncilRow2Visible.value = true
        if (target.classList.contains('CouncilRow3Visible-section')) CouncilRow3Visible.value = true
        if (target.classList.contains('Chairman-section')) ChairmanVisible.value = true
        if (target.classList.contains('SKRow1Visible-section')) SKRow1Visible.value = true
        if (target.classList.contains('SKRow2Visible-section')) SKRow2Visible.value = true
        if (target.classList.contains('SKRow3Visible-section')) SKRow3Visible.value = true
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

onUnmounted(() => {
  window.removeEventListener('scroll', handleScroll)
})
</script>

<template>
    <TopBar />
    <MastHead />
  
    <!-- Container -->
    <div class="flex flex-col lg:flex-row bg-gray-50 min-h-screen">
        <div class="header-section animate-section"
            :class="[
            'transition-all duration-800 transform',
            headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
            ]">
            <BarangayNavBar/>
        </div>
  
      <!-- Mobile Hamburger -->
      <div class="lg:hidden relative flex items-center px-4 py-3 bg-gray-100 text-black">
        <button @click="toggleMobileMenu" class="focus:outline-none text-2xl">
          <img class="w-8 h-8" src="/icons/menu.png"/>
        </button>
      </div>
  
      <!-- Mobile Menu -->
      <transition name="slide-down">
        <div
          v-if="mobileMenuOpen"
          class="lg:hidden bg-gray-200 text-white px-4 py-3 space-y-2"
        >
        <!-- Barangay NavBar-->
            <div class="bg-white shadow-lg top-[45px] left-0 w-full z-50">
        <div class="p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-6">Barangays</h2>
            <nav class="space-y-2">
                <!-- Barangay Anayan -->
                <Link 
                    href="/BarangayAnayan"
                    class="block w-full px-4 py-3 text-left text-gray-700 border-blue-500 rounded-r-lg hover:bg-gray-100 hover:text-gray-900 transition-colors"
                >
                    <div class="flex items-center " >
                        <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                        <span class="font-medium">Barangay Anayan</span>
                    </div>
                </Link>

                <!-- Barangay Binanwaanan -->
                <Link 
                    href="/BarangayBinanwaanan"
                    class="block w-full px-4 py-3 text-left text-gray-700 border-l-4 border-blue-500 rounded-r-lg bg-blue-50 hover:bg-blue-100 hover:text-blue-900 transition-colors"
                >
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-3 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                        <span class="font-medium">Barangay Binanwaanan</span>
                    </div>
                </Link>

                <!-- Barangay Binongbong -->
                <Link 
                    href="/BarangayBinongbong" 
                    class="block w-full px-4 py-3 text-left text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition-colors rounded-lg"
                >
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                        <span class="font-medium">Barangay Binongbong</span>
                    </div>
                </Link>

                <!-- Barangay Cadlan -->
                <Link 
                    href="/BarangayCadlan" 
                    class="block w-full px-4 py-3 text-left text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition-colors rounded-lg"
                >
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                        <span class="font-medium">Barangay Cadlan</span>
                    </div>
                </Link>

                <!-- Barangay Caroyroyan -->
                <Link 
                    href="/BarangayCaroyroyan" 
                    class="block w-full px-4 py-3 text-left text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition-colors rounded-lg"
                >
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                        <span class="font-medium">Barangay Caroyroyan</span>
                    </div>
                </Link>
            </nav>
        </div>
            </div>  

        </div>
      </transition>
  
      <!-- Main Content Area -->
      <div class="w-full lg:w-3/5 px-6 py-10 overflow-y-auto">
      
        <h1 class="text-3xl font-bold mb-6 header-section animate-section" 
            :class="[
            'transition-all duration-800 delay-100 transform',
            headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
            ]" >Barangay Anayan</h1>
        <div class="bg-white rounded-lg shadow-lg p-6"> 
            <div class="header-section animate-section" 
            :class="[
            'transition-all duration-900 delay-200 transform',
            headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
            ]" >
          <MunicipalityMap />
                </div>

          <br/> 
                <div class="header-section animate-section" 
                    :class="[
                    'transition-all duration-1100 delay-400 transform',
                    headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                    ]">
                    <h2>The Location of Barangay Binanwaanan is right beside the San Pablo Church, main road of San Pedro Highway. This Barangay is the 2nd largest barangay in terms of square kilometers estimated 1.4726 kilometers and 3rd in terms of Population.</h2>
                    <br/>
                    <h2>
                        Anayan is a semi-rural barangay strategically located along the Maharlika Highway, making it a vital gateway to Pili and the wider province of Camarines Sur. Flanked by rice fields, coconut groves, and small commercial hubs, Anayan balances agricultural charm with signs of gradual urban development. Daily life here is marked by community-oriented traditions: early morning masses, bustling talipapa (small markets), and the sight of farmers tending to their fields as jeepneys and tricycles navigate the road connecting Anayan to the heart of Pili.
                            <br/>
                            <br/>
                        At the center of Anayan’s life is its chapel and barangay hall, often serving as venues for meetings, fiestas, and civic activities. Despite modernization, Anayan’s landscape still whispers stories of the past, seen in old family homes built of wood and stone, and in the communal spaces where elders recount tales of yesteryears.
                        Among the most enduring local stories are those tied to Anayan’s name itself. It is said that the term “Anayan” is derived from a local Bicol word referring to a place of convergence or meeting point—a fitting name, considering its location where travelers from different directions pause and gather.    
                    </h2>
                    <br/>
                    </div>
                    <div class="flex justify-center pb-8 image-section animate-section" 
                        :class="[
                        'transition-all duration-800 transform',
                        imageVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                        <img 
                            src="/images/BarangayHall.jpg" 
                            alt="Health Services Enhancement" 
                            class="w-180 h-100 object-cover"
                        />
                    </div>
                    
                                <!-- Title of Barangay Officials -->
                                 
            <div class="h-[55px] bg-gray-900 text-white flex items-center justify-center font-semibold rounded-md shadow-sm tracking-wide BarangayTitleVisible-section animate-section" 
                        :class="[
                        'transition-all duration-800 transform',
                        BarangayTitleVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                Barangay Officials
            </div>

            <!-- Barangay Officials Section -->
            <div class="py-8">
                <!-- Barangay Captain -->
                <div class="flex justify-center mb-8 KapitanVisible-section animate-section" 
                        :class="[
                        'transition-all duration-800 transform',
                        KapitanVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                    <div class="text-center">
                        <div class="w-60 h-60 bg-gray-200  mx-auto mb-4 flex items-center justify-center shadow-lg">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-60 h-60 object-cover"
                        />
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Barangay Captain Name</h3>
                        <p class="text-gray-600 font-medium">Barangay Captain</p>
                    </div>
                </div>

                <!-- Barangay Councilors -->
                <div class="grid grid-cols-3 gap-6 max-w-4xl mx-auto CoucilRow1Visible-section animate-section" 
                        :class="[
                        'transition-all duration-800 transform',
                        CouncilRow1Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                    <!-- Councilor 1 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">Councilor Name 1</h4>
                        <p class="text-xs text-gray-600">Barangay Councilor</p>
                    </div>

                    <!-- Councilor 2 -->
                    <div class="text-center CouncilRow1Visible-section animate-section" 
                        :class="[
                        'transition-all duration-800 transform',
                        CouncilRow1Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">Councilor Name 2</h4>
                        <p class="text-xs text-gray-600">Barangay Councilor</p>
                    </div>

                    <!-- Councilor 3 -->
                    <div class="text-center CouncilRow1Visible-section animate-section" 
                        :class="[
                        'transition-all duration-800 transform',
                        CouncilRow1Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">Councilor Name 3</h4>
                        <p class="text-xs text-gray-600">Barangay Councilor</p>
                    </div>

                    <!-- Councilor 4 -->
                    <div class="text-center CouncilRow2Visible-section animate-section" 
                        :class="[
                        'transition-all duration-800 transform',
                        CouncilRow2Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">Councilor Name 4</h4>
                        <p class="text-xs text-gray-600">Barangay Councilor</p>
                    </div>

                    <!-- Councilor 5 -->
                    <div class="text-center CouncilRow2Visible-section animate-section" 
                        :class="[
                        'transition-all duration-800 transform',
                        CouncilRow2Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">Councilor Name 5</h4>
                        <p class="text-xs text-gray-600">Barangay Councilor</p>
                    </div>

                    <!-- Councilor 6 -->
                    <div class="text-center CouncilRow2Visible-section animate-section" 
                        :class="[
                        'transition-all duration-800 transform',
                        CouncilRow2Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">Councilor Name 6</h4>
                        <p class="text-xs text-gray-600">Barangay Councilor</p>
                    </div>

                    <!-- Councilor 7 -->
                    <div class="text-center CouncilRow3Visible-section animate-section" 
                        :class="[
                        'transition-all duration-800 transform',
                        CouncilRow3Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">Councilor Name 7</h4>
                        <p class="text-xs text-gray-600">Barangay Councilor</p>
                    </div>

                    <!-- Councilor 8 -->
                    <div class="text-center CouncilRow3Visible-section animate-section" 
                        :class="[
                        'transition-all duration-800 transform',
                        CouncilRow3Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">Councilor Name 8</h4>
                        <p class="text-xs text-gray-600">Barangay Councilor</p>
                    </div>

                    <!-- Councilor 9 -->
                    <div class="text-center CouncilRow3Visible-section animate-section" 
                        :class="[
                        'transition-all duration-800 transform',
                        CouncilRow3Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">Councilor Name 9</h4>
                        <p class="text-xs text-gray-600">Barangay Councilor</p>
                    </div>
                </div>
            </div>

            <!-- Title of SK Officials -->
            <div class="h-[55px] bg-gray-900 text-white flex items-center justify-center font-semibold rounded-md shadow-sm tracking-wide SKTitleVisible-section animate-section" 
                        :class="[
                        'transition-all duration-800 transform',
                        SKTitleVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                Sangguniang Kabataan Officials
            </div>

                       <!-- Sangguniang Kabataan Officials Section -->
                       <div class="py-8">
                <!-- Sk Chairman) -->
                <div class="flex justify-center mb-8 ChairmanVisible-section animate-section" 
                    :class="[
                        'transition-all duration-800 transform',
                        ChairmanVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                    <div class="text-center">
                        <div class="w-60 h-60 bg-gray-200  mx-auto mb-4 flex items-center justify-center shadow-lg">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-60 h-60 object-cover"
                        />
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Sangguniang Kabataan Chairman Name</h3>
                        <p class="text-gray-600 font-medium">Sangguniang Kabataan Chairman</p>
                    </div>
                </div>

                <!-- Barangay Councilors -->
                <div class="grid grid-cols-3 gap-6 max-w-4xl mx-auto">
                    <!-- Councilor 1 -->
                    <div class="text-center SKRow1Visible-section animate-section" .
                        :class="[
                        'transition-all duration-800 transform',
                        SKRow1Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">SK Councilor Name 1</h4>
                        <p class="text-xs text-gray-600">SK Councilor</p>
                    </div>

                    <!-- Councilor 2 -->
                    <div class="text-center SKRow1Visible-section animate-section" 
                        :class="[
                        'transition-all duration-800 transform',
                        SKRow1Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">SK Councilor Name 1</h4>
                        <p class="text-xs text-gray-600">SK Councilor</p>
                    </div>

                    <!-- Councilor 3 -->
                    <div class="text-center SKRow1Visible-section animate-section" 
                        :class="[
                        'transition-all duration-800 transform',
                        SKRow1Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">SK Councilor Name 1</h4>
                        <p class="text-xs text-gray-600">SK Councilor</p>
                    </div>

                    <!-- Councilor 4 -->
                    <div class="text-center SKRow2Visible-section animate-section" 
                        :class="[
                        'transition-all duration-800 transform',
                        SKRow2Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">SK Councilor Name 1</h4>
                        <p class="text-xs text-gray-600">SK Councilor</p>
                    </div>

                    <!-- Councilor 5 -->
                    <div class="text-center SKRow2Visible-section animate-section" 
                        :class="[
                        'transition-all duration-800 transform',
                        SKRow2Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">SK Councilor Name 1</h4>
                        <p class="text-xs text-gray-600">SK Councilor</p>
                    </div>

                    <!-- Councilor 6 -->
                    <div class="text-center SKRow2Visible-section animate-section" 
                        :class="[
                        'transition-all duration-800 transform',
                        SKRow2Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">SK Councilor Name 1</h4>
                        <p class="text-xs text-gray-600">SK Councilor</p>
                    </div>

                    <!-- Councilor 7 -->
                    <div class="text-center SKRow3Visible-section animate-section"
                        :class="[
                        'transition-all duration-800 transform',
                        SKRow3Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">SK Councilor Name 1</h4>
                        <p class="text-xs text-gray-600">SK Secretary</p>
                    </div>

                    <!-- Councilor 8 -->
                    <div class="text-center SKRow3Visible-section animate-section" 
                        :class="[
                        'transition-all duration-800 transform',
                        SKRow3Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">SK Councilor Name 1</h4>
                        <p class="text-xs text-gray-600">SK Councilor</p>
                    </div>

                    <!-- Councilor 9 -->
                    <div class="text-center SKRow3Visible-section animate-section" 
                        :class="[
                        'transition-all duration-800 transform',
                        SKRow3Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">SK Councilor Name 1</h4>
                        <p class="text-xs text-gray-600">SK Treasurer</p>
                    </div>
                </div>
            </div>
        </div>
      </div>
  
      <!-- Right Sidebar -->
      <div class="hidden lg:block w-1/5 border-l border-gray-200 bg-white header-section animate-section"
          :class="[
          'transition-all duration-1000 delay-300 transform',
          headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
          ]">
        <RightSideBar />
      </div>
    </div>
  
    <AgencyFooter />
    <StandardFooter />
    <BackToTop />
  </template>

<style>
.slide-down-enter-active,
.slide-down-leave-active {
  transition: all 0.3s ease;
}
.slide-down-enter-from,
.slide-down-leave-to {
  opacity: 0;
  transform: translateY(-10px);
}
</style>

