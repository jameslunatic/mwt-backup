
<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue';

const isVisible = ref(false)
const rightsidebarVisible = ref(false)
const transparencyVisible = ref(false)
const registrationVisible = ref(false)
const safetysealVisible = ref(false)
const citizenVisible = ref(false)
const archivesVisible = ref(false)
const showBackToTop = ref(false)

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
        if (target.classList.contains('header-section')) rightsidebarVisible.value = true
        if (target.classList.contains('transparency-section')) transparencyVisible.value = true
        if (target.classList.contains('registration-section')) registrationVisible.value = true
        if (target.classList.contains('safetyseal-section')) safetysealVisible.value = true
        if (target.classList.contains('citizen-section')) citizenVisible.value = true
        if (target.classList.contains('archives-section')) archivesVisible.value = true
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
    <!-- Right Sidebar -->
    <div class="w-full space-y-6"
    :class="[
            'transition-all duration-800 delay-1000 transform',
            transparencyVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
            ]">
      <!-- Four Content Boxes Section -->
      <div class="space-y-4">
        <!-- Item Card Component -->
         <div class="transparency-section animate-section"
         :class="[
            'transition-all duration-800 delay-200 transform',
            transparencyVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
            ]">
        <a href="/TransparencySeal" class="block w-full">
          <img 
            src="/images/transparency-seal.jpg" 
            alt="Transparency Seal"
            class="w-full object-cover rounded-lg shadow-md"
            onerror="this.src='/images/placeholder-seal.jpg'"
          />
        </a></div>
  
        <div class="registration-section animate-section"
        :class="[
            'transition-all duration-800 delay-400 transform',
            registrationVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
            ]">
        <a href="/CertificateOfRegistration" class="block w-full">
          <img 
            src="/images/certificate-registration.jpg" 
            alt="Certificate of Registration"
            class="w-full object-cover rounded-lg shadow-md"
            onerror="this.src='/images/placeholder-certificate.jpg'"
          />
        </a></div>
  
        <div class="safetyseal-section animate-section"
        :class="[
            'transition-all duration-800 delay-600 transform',
            safetysealVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
            ]">
        <a href="/SafetySeal" class="block w-full">
          <img 
            src="/images/Safety-seal.png" 
            alt="Safety Seal"
            class="w-full object-cover rounded-lg shadow-md"
            onerror="this.src='/images/placeholder-safety.jpg'"
          />
        </a></div>
  
        <div class="citizen-section animate-section"
        :class="[
            'transition-all duration-800 delay-800 transform',
            citizenVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
            ]">
        <a href="/CitizensCharter" class="block w-full">
          <img 
            src="/images/citizens-charter.png" 
            alt="Citizen's Charter"
            class="w-full object-cover rounded-lg shadow-md"
            onerror="this.src='/images/placeholder-charter.jpg'"
          />
        </a>
      </div>
  
      <!-- Archives Dropdown -->
      <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-lg shadow-lg p-6 archives-section animate-section"
      :class="[
            'transition-all duration-800 delay-400 transform',
            archivesVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
            ]">
        <div class="flex items-center justify-between mb-4">
          <a href="/Archives">
            <h3 class="text-lg font-bold text-gray-900">Archives</h3>
          </a>
          <a href="/Archives">
            <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
              </path>
            </svg>
          </a>
        </div>
  
        <!-- Dropdown -->
        <div class="mb-4">
          <label for="archive-month" class="block text-sm font-medium text-gray-700 mb-2">Select Year</label>
          <select 
            id="archive-month"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-500 text-sm"
          >
            <option value="">Choose a year...</option>
            <option value="2024">2024 (7)</option>
            <option value="2023">2023 (4)</option>
            <option value="2022">2022 (3)</option>
            <option value="2021">2021 (3)</option>
            <option value="2020">2020 (3)</option>
            <option value="2019">2019 (3)</option>
            <option value="2018">2018 (4)</option>
          </select>
        </div>
  
        <!-- Recent Archives -->
        <div class="bg-white rounded-lg p-4 shadow-sm">
          <div class="flex items-center justify-between mb-2">
            <h4 class="font-semibold text-gray-900 text-sm">Recent Archives</h4>
          </div>
          <div class="space-y-2">
            <div class="flex items-center justify-between text-xs">
              <span class="text-gray-600">December 2024</span>
              <span class="text-gray-500">15 documents</span>
            </div>
            <div class="flex items-center justify-between text-xs">
              <span class="text-gray-600">November 2024</span>
              <span class="text-gray-500">23 documents</span>
            </div>
            <div class="flex items-center justify-between text-xs">
              <span class="text-gray-600">October 2024</span>
              <span class="text-gray-500">18 documents</span>
            </div>
          </div>
        </div>
      </div>
    </div>
    </div>
  </template>
  