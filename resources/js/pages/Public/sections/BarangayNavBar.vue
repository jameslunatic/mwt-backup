<template>
    <div class="">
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
    class="lg:hidden fixed left-0 w-full bg-gray-200 px-4 py-3 space-y-2 z-50"
  >
    <div class="bg-white shadow-lg top-[45px] left-0 w-full z-50">
      <div class="p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-6">Barangays</h2>

        <!-- Barangay Barangay Anayan -->
        <nav class="space-y-2">
            <Link 
            href="/BarangayAnayan"
            class="block w-full px-4 py-3 text-left text-gray-700 rounded-r-lg hover:bg-gray-100 hover:text-gray-900 transition-colors"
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
                    class="block w-full px-4 py-3 text-left text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition-colors rounded-lg"
                >
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
  
    <!-- Desktop Sidebar -->
    <div class="hidden lg:flex top-[<header-height>] left-0 h-[calc(100%-<header-height>)] w-64 bg-white shadow-lg z-50 flex-col">
      <div class="p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-6">Barangays</h2>
        <nav class="space-y-2">

            <!--Barangay Anayan-->
          <Link 
            href="/BarangayAnayan"
            class="block w-full px-4 py-3 text-left text-gray-700 rounded-r-lg hover:bg-gray-100 hover:text-gray-900 transition-colors"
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
                    class="block w-full px-4 py-3 text-left text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition-colors rounded-lg"
                >
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
  </template>
  
  <script setup lang="ts">
  import { Link } from '@inertiajs/vue3'
  import { ref } from 'vue'
  
  const mobileMenuOpen = ref(false)
  const toggleMobileMenu = () => {
    mobileMenuOpen.value = !mobileMenuOpen.value
  }
  </script>
  
  <style>
  .slide-down-enter-active, .slide-down-leave-active {
    transition: all 0.3s ease;
  }
  .slide-down-enter-from {
    transform: translateY(-100%);
  }
  .slide-down-leave-to {
    transform: translateY(-100%);
  }
  </style>
  