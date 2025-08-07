<script setup lang="ts">
import { ref } from 'vue';
import TopBar from './sections/TopBar.vue';
import MastHead from './sections/MastHead.vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import StandardFooter from './sections/StandardFooter.vue';
import RightSideBar from './sections/RightSideBar.vue';
import MunicipalityMap from './sections/MunicipalityMap.vue';
import BackToTop from './sections/BackToTop.vue';
import { Link } from '@inertiajs/vue3';
import BarangayNavBar from './sections/BarangayNavBar.vue';

const mobileMenuOpen = ref(false);
const toggleMobileMenu = () => {
  mobileMenuOpen.value = !mobileMenuOpen.value;
};
</script>

<template>
    <TopBar />
    <MastHead />
  
    <!-- Container -->
    <div class="flex flex-col lg:flex-row bg-gray-50 min-h-screen">
        <BarangayNavBar/>
  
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
                    <div class="flex items-center">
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
      
        <h1 class="text-3xl font-bold mb-6">Barangay Binanwaanan</h1>
        <div class="bg-white rounded-lg shadow-lg p-6">
          <MunicipalityMap />

          <br/>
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
                    <div class="flex justify-center">
                        <img 
                            src="/images/BarangayHall.jpg" 
                            alt="Health Services Enhancement" 
                            class="w-140 h-80 object-cover"
                            />
                    </div>
                    
                                <!-- Title of Barangay Officials -->
            <div class="h-[55px] bg-gray-900 text-white flex items-center justify-center font-semibold rounded-md shadow-sm tracking-wide">
                Barangay Officials
            </div>

            <!-- Barangay Officials Section -->
            <div class="py-8">
                <!-- Barangay Captain -->
                <div class="flex justify-center mb-8">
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
                <div class="grid grid-cols-3 gap-6 max-w-4xl mx-auto">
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
                    <div class="text-center">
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
                    <div class="text-center">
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
                    <div class="text-center">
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
                    <div class="text-center">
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
                    <div class="text-center">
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
                    <div class="text-center">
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
                    <div class="text-center">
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
                    <div class="text-center">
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
            <div class="h-[55px] bg-gray-900 text-white flex items-center justify-center font-semibold rounded-md shadow-sm tracking-wide">
                Sangguniang Kabataan Officials
            </div>

                       <!-- Sangguniang Kabataan Officials Section -->
                       <div class="py-8">
                <!-- Sk Chairman) -->
                <div class="flex justify-center mb-8">
                    <div class="text-center">
                        <div class="w-60 h-60 bg-gray-200  mx-auto mb-4 flex items-center justify-center shadow-lg">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-60 h-60 object-cover"
                        />
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Sangguniang Kabataan Chairma   n Name</h3>
                        <p class="text-gray-600 font-medium">Sangguniang Kabataan Chairman</p>
                    </div>
                </div>

                <!-- Barangay Councilors (3x3 Grid) -->
                <div class="grid grid-cols-3 gap-6 max-w-4xl mx-auto">
                    <!-- Councilor 1 -->
                    <div class="text-center">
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
                    <div class="text-center">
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
                    <div class="text-center">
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
                    <div class="text-center">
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
                    <div class="text-center">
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
                    <div class="text-center">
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
                    <div class="text-center">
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
                    <div class="text-center">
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
                    <div class="text-center">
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
      <div class="hidden lg:block w-1/5 border-l border-gray-200 bg-white">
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

