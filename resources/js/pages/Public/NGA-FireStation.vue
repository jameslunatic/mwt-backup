<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue';
import TopBar from './sections/TopBar.vue';
import MastHead from './sections/MastHead.vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import StandardFooter from './sections/StandardFooter.vue';
import RightSideBar from './sections/RightSideBar.vue';
import BackToTop from './sections/BackToTop.vue';

const isVisible = ref(false)
const headerVisible = ref(false)
const logoVisible = ref(false)
const missionVisible = ref(false)
const visionVisible = ref(false)
const servicesVisible = ref(false)
const chartVisible = ref(false)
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
        if (target.classList.contains('logo-section')) logoVisible.value = true
        if (target.classList.contains('mission-section')) missionVisible.value = true
        if (target.classList.contains('vision-section')) visionVisible.value = true
        if (target.classList.contains('services-section')) servicesVisible.value = true
        if (target.classList.contains('chart-section')) chartVisible.value = true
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
    <TopBar/>
    <MastHead/>

    <!-- Main Content with Sidebar Layout -->
    <div class="min-h-screen bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Two Column Layout -->
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Main Content Area -->
                <div class="flex-1 bg-white rounded-lg shadow-lg p-8 mb-8">
                    <!-- Page Header -->
                    <div class="text-center mb-12">
                      <div class="logo-section animate-section"
                      :class="[
                          'transition-all duration-800 delay-200 transform',
                          logoVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                          ]">
                        <img src="/images/BFP.png" alt="BFP Logo" class="mx-auto mb-4 w-46 h-46 object-cover"></div>
                        <h1 class="text-4xl font-bold text-gray-900 mb-4 header-section animate-section"
                        :class="[
                          'transition-all duration-800 delay-400 transform',
                          headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                          ]">
                            Bureau of Fire Protection (BFP)
                        </h1>
                        <p class="text-xl text-gray-600 max-w-3xl mx-auto"
                        :class="[
                          'transition-all duration-800 delay-600 transform',
                          headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                          ]">
                            Protect and Serve
                        </p>
                    </div>

                    <!-- Description Section -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center header-section animate-section"
                        :class="[
                          'transition-all duration-800 delay-400 transform',
                          headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                          ]">
                            About Bureau of Fire Protection (BFP)
                        </h2>
                        <div class="prose max-w-none text-gray-700 leading-relaxed"
                          :class="[
                          'transition-all duration-800 delay-800 transform',
                          headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                          ]">
                            <p class="mb-4">
                                The BFP is responsible for ensuring public safety through the prevention or suppression of all destructive 
                                fires on buildings, houses, and other similar structure, forests, and land transportation vehicles and 
                                equipment, ships/vessels docked at piers, wharves or anchored at major seaports, petroleum industry 
                                installations. It is also responsible for the enforcement of the Fire Code of the Philippines (PD 1185) 
                                and other related laws, conduct investigations involving fire incidents and causes thereof including the 
                                filing of appropriate complaints/cases.
                            </p>
                            <p class="mb-4">
                                Republic Act No. 6975, or the Department of Interior and Local Government Act of 1990, took effect on 
                                January 1, 1991 and paved the way for the establishment of the Philippine National Police, BFP and Bureau 
                                of Jail Management and Penology as separate entities.
                            </p>
                        </div>
                    </div>

                    <!-- Mission and Vision Section -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8 ">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center mission-section animate-section"
                        :class="[
                          'transition-all duration-800 delay-200 transform',
                          missionVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                          ]">
                            Mission and Vision
                        </h2>
                        <div class="grid md:grid-cols-2 gap-8 mission-section animate-section">
                            <div class="bg-blue-50 rounded-lg p-6">
                                <h3 class="text-xl font-bold text-blue-900 mb-4 mission-section animate-section"
                                :class="[
                          'transition-all duration-800 delay-400 transform',
                          missionVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                          ]">Mission</h3>
                                <p class="text-blue-800 leading-relaxed mission-section animate-section"
                                :class="[
                          'transition-all duration-800 delay-600 transform',
                          missionVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                          ]">
                                    To deliver credible, transparent, and accessible elections through the effective and efficient 
                                    implementation of electoral laws and the use of appropriate technology, ensuring the sovereign 
                                    will of the Filipino people is expressed through the ballot.
                                </p>
                            </div>
                            <div class="bg-green-50 rounded-lg p-6 vision-section animate-section">
                                <h3 class="text-xl font-bold text-green-900 mb-4"
                                :class="[
                          'transition-all duration-800 delay-400 transform',
                          visionVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                          ]">Vision</h3>
                                <p class="text-green-800 leading-relaxed"
                                :class="[
                          'transition-all duration-800 delay-600 transform',
                          visionVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                          ]">
                                    To be the leading electoral management body in Asia, recognized for excellence in democratic 
                                    governance and electoral integrity, contributing to the strengthening of democracy in the Philippines.
                                </p>
                            </div>
                        </div>
                    </div>

<!-- Services Section -->
<div class="bg-white rounded-lg shadow-lg p-8 mb-8 services-section animate-section">
  <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center"
    :class="[
      'transition-all duration-800 delay-200 transform',
      servicesVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
      ]">
    Services Offered
  </h2>

  <div class="space-y-4">
    <!-- Service Box -->
    <div class="flex items-start bg-gray-50 rounded-lg p-4 hover:shadow-md transition" 
      :class="[
      'transition-all duration-800 delay-400 transform',
      servicesVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
      ]">
      <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center mr-4">
        <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path>
        </svg>
      </div>
      <div>
        <h3 class="text-lg font-semibold text-gray-900 mb-1">Issuance of Fire Safety Inspection Certificate (FSIC)</h3>
        <p class="text-sm text-black">
            Conducting inspections of buildings and establishments to ensure compliance with the Fire Code and issuing the necessary certificates for business permits.
        </p>
      </div>
    </div>

    <div class="flex items-start bg-gray-50 rounded-lg p-4 hover:shadow-md transition"
    :class="[
      'transition-all duration-800 delay-600 transform',
      servicesVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
      ]">
      <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center mr-4">
        <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path>
        </svg>
      </div>
      <div>
        <h3 class="text-lg font-semibold text-gray-900 mb-1">Fire Safety Education and Information Campaigns</h3>
        <p class="text-sm text-black">
            Organizing seminars, lectures, and drills on fire prevention, evacuation procedures, and disaster preparedness for schools, offices, and communities.
        </p>
      </div>
    </div>

    <div class="flex items-start bg-gray-50 rounded-lg p-4 hover:shadow-md transition"
    :class="[
      'transition-all duration-800 delay-800 transform',
      servicesVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
      ]">
      <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center mr-4">
        <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
      </div>
      <div>
        <h3 class="text-lg font-semibold text-gray-900 mb-1">Fire Suppression and Emergency Response</h3>
        <p class="text-sm text-black">
            Responding to fire incidents, vehicular accidents, chemical spills, and other related emergencies within the municipality.
        </p>
      </div>
    </div>

    <div class="flex items-start bg-gray-50 rounded-lg p-4 hover:shadow-md transition"
    :class="[
      'transition-all duration-800 delay-1000 transform',
      servicesVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
      ]">
      <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center mr-4">
        <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
      </div>
      <div>
        <h3 class="text-lg font-semibold text-gray-900 mb-1">Conduct of Fire Drills and Evacuation Planning</h3>
        <p class="text-sm text-black">
            Assisting schools, businesses, and government offices in preparing and conducting fire and earthquake drills, and helping create evacuation plans.
        </p>
      </div>
    </div>

    <div class="flex items-start bg-gray-50 rounded-lg p-4 hover:shadow-md transition"
    :class="[
      'transition-all duration-800 delay-1200 transform',
      servicesVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
      ]">
      <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center mr-4">
        <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
        </svg>
      </div>
      <div>
        <h3 class="text-lg font-semibold text-gray-900 mb-1">Investigation of Fire Incidents</h3>
        <p class="text-sm text-black">
            Conducting investigations to determine the cause and origin of fire incidents and preparing official reports.
        </p>
      </div>
    </div>

    <div class="flex items-start bg-gray-50 rounded-lg p-4 hover:shadow-md transition"
    :class="[
      'transition-all duration-800 delay-1400 transform',
      servicesVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
      ]">
      <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center mr-4">
        <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
      </div>
      <div>
        <h3 class="text-lg font-semibold text-gray-900 mb-1">Issuance of Notice to Comply / Notice to Correct Violations (NTC / NTCV)</h3>
        <p class="text-sm text-black">
            Recommending corrective measures to establishments found non-compliant during inspections to improve fire safety and prevent hazards.
        </p>
      </div>
    </div>
  </div>
</div>



<!-- Organizational Chart Box -->
<div class="bg-white rounded-lg shadow-lg p-6 mb-6 chart-section animate-section"
:class="[
      'transition-all duration-800 delay-200 transform',
      chartVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
      ]">
    <!-- Title -->
    <h2 class="text-2xl font-bold text-gray-900 mb-4 text-center">
    Organizational Chart
  </h2>

<div class="overflow-x-auto">
  <table class="min-w-full border border-gray-300">
    <thead>
      <tr class="bg-gray-700 text-white">
        <th class="w-1/3 px-4 py-3 text-left">Name</th>
        <th class="w-3/4 px-4 py-3 text-left border-l border-gray-300">Position</th>
      </tr>
    </thead>
    <tbody>
      <tr class="border-t border-gray-300">
        <td class="px-2 py-2 text-xs font-semibold bg-gray-200"> PCPT RECHILDA M. MATIAS </td>
        <td class="px-4 py-2 border-l border-gray-300 text-xs"> Acting Chief of Police </td>
      </tr>
      <tr class="border-t border-gray-300">
        <td class="px-4 py-2 text-xs font-semibold bg-gray-250">PCPT NOE B. BALANTES </td>
        <td class="px-4 py-2 border-l border-gray-300 text-xs"> Deputy Chief of Police. </td>
      </tr>
      <tr class="border-t border-gray-300">
        <td class="px-4 py-2 text-xs font-semibold bg-gray-200">PCPT NOE B. BALANTES </td>
        <td class="px-4 py-2 border-l border-gray-300 text-xs"> Deputy Chief of Police. </td>
      </tr>
      <tr class="border-t border-gray-300">
        <td class="px-4 py-2 text-xs font-semibold bg-gray-250">PCPT NOE B. BALANTES </td>
        <td class="px-4 py-2 border-l border-gray-300 text-xs"> Deputy Chief of Police. </td>
      </tr>
      <tr class="border-t border-gray-300">
        <td class="px-4 py-2 text-xs font-semibold bg-gray-200">PCPT NOE B. BALANTES </td>
        <td class="px-4 py-2 border-l border-gray-300 text-xs"> Deputy Chief of Police. </td>
      </tr>
      <tr class="border-t border-gray-300">
        <td class="px-4 py-2 text-xs font-semibold bg-gray-250">PCPT NOE B. BALANTES </td>
        <td class="px-4 py-2 border-l border-gray-300 text-xs"> 	Police Community Affairs and Development Police Non-Commissioned Officer </td>
      </tr>
      <tr class="border-t border-gray-300">
        <td class="px-4 py-2 text-xs font-semibold bg-gray-200">PCPT NOE B. BALANTES </td>
        <td class="px-4 py-2 border-l border-gray-300 text-xs"> Deputy Chief of Police. </td>
      </tr>
      <tr class="border-t border-gray-300">
        <td class="px-4 py-2 text-xs font-semibold bg-gray-250">PCPT NOE B. BALANTES </td>
        <td class="px-4 py-2 border-l border-gray-300 text-xs"> Deputy Chief of Police. </td>
      </tr>
      <tr class="border-t border-gray-300">
        <td class="px-4 py-2 text-xs font-semibold bg-gray-200">PCPT NOE B. BALANTES </td>
        <td class="px-4 py-2 border-l border-gray-300 text-xs"> Family Juvenile Gender Development Police Non-Commissioned Officer </td>
      </tr>
      <tr class="border-t border-gray-300">
        <td class="px-4 py-2 text-xs font-semibold bg-gray-250">PCPT NOE B. BALANTES </td>
        <td class="px-4 py-2 border-l border-gray-300 text-xs"> Deputy Chief of Police. </td>
      </tr>
      <tr class="border-t border-gray-300">
        <td class="px-4 py-2 text-xs font-semibold bg-gray-200">PCPT NOE B. BALANTES </td>
        <td class="px-4 py-2 border-l border-gray-300 text-xs"> Deputy Chief of Police. </td>
      </tr>
      <tr class="border-t border-gray-300">
        <td class="px-4 py-2 text-xs font-semibold bg-gray-250">PCPT NOE B. BALANTES </td>
        <td class="px-4 py-2 border-l border-gray-300 text-xs"> Human Rights Affairs Officer /Provincial Plans and Program Unit Police Non-Commissioned Officer </td>
      </tr>
      <tr class="border-t border-gray-300">
        <td class="px-4 py-2 text-xs font-semibold bg-gray-200">PCPT NOE B. BALANTES </td>
        <td class="px-4 py-2 border-l border-gray-300 text-xs"> Police Community Affairs and Development Police Non-Commissioned Officer </td>
      </tr>
      <tr class="border-t border-gray-300">
        <td class="px-4 py-2 text-xs font-semibold bg-gray-250">PCPT NOE B. BALANTES </td>
        <td class="px-4 py-2 border-l border-gray-300 text-xs"> Deputy Chief of Police. </td>
      </tr>
      <tr class="border-t border-gray-300">
        <td class="px-4 py-2 text-xs font-semibold bg-gray-200">PCPT NOE B. BALANTES </td>
        <td class="px-4 py-2 border-l border-gray-300 text-xs"> Municipal Executive Senior Police Officer </td>
      </tr>
    </tbody>
  </table>
</div>
</div>


                </div>

                <!-- Right Sidebar -->
                <div class="lg:w-80 flex-shrink-0 "  >
                    <RightSideBar/>
                </div>
            </div>
        </div>
    </div>

    <AgencyFooter/>
    <StandardFooter/>
    <BackToTop/>
</template>