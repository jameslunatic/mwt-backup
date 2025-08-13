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
                <div class="flex-1  bg-white rounded-lg shadow-lg p-8 mb-8">
                    <!-- Page Header -->
                    <div class="text-center mb-12 header-section animate-section">
                      <img src="/images/PNP.png" alt="BFP Logo" class="mx-auto mb-4 w-36 h-46 object-cover"
                      :class="[
                          'transition-all duration-800 delay-200 transform',
                          headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                          ]">
                        <h1 class="text-4xl font-bold text-gray-900 mb-4" 
                        :class="[
                          'transition-all duration-800 delay-400 transform',
                          headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                          ]">
                            Philippine National Police (PNP)
                        </h1>
                        <p class="text-xl text-gray-600 max-w-3xl mx-auto"
                        :class="[
                          'transition-all duration-800 delay-600 transform',
                          headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                          ]">
                            To Serve and Protect
                        </p>
                    </div>

                    <!-- Description Section -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8 header-section animate-section">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center"
                        :class="[
                          'transition-all duration-800 delay-400 transform',
                          headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                          ]">
                            About Philippine National Police (PNP)
                        </h2>
                        <div class="prose max-w-none text-gray-700 leading-relaxed"
                          :class="[
                          'transition-all duration-800 delay-800 transform',
                          headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                          ]">
                            <p class="mb-4">
                                The Philippine National Police (PNP) is the national police force of the Philippines, responsible for 
                                enforcing laws, maintaining peace and order, and ensuring public safety. It investigates crimes, arrests 
                                offenders, and works to bring them to justice. The PNP also handles tasks like issuing licenses for firearms 
                                and explosives, and regulating security agencies. 
                            </p>
                            <p class="mb-4">
                                The Philippine National Police Academy (PNPA) was established on August 26, 1977, to provide education and 
                                training for police, jail, and fire services in the Philippines.
                            </p>
                            <p>
                              The Department’s vision is to produce “Filipino learners who are holistically developed, equipped with 21st-century 
                              skills, and imbued with values enabling them to contribute meaningfully to nation-building.” Guided by its mission 
                              and core values of Maka-Diyos, Maka-Tao, Makakalikasan, at Makabansa, DepEd plays a central role in shaping the 
                              country’s future through education.
                            </p>
                        </div>
                    </div>

                    <!-- Mission and Vision Section -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center mission-section animate-section"
                        :class="[
                          'transition-all duration-800 delay-200 transform',
                          missionVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                          ]">
                            Mission and Vision
                        </h2>
                        <div class="grid md:grid-cols-2 gap-8">
                            <div class="bg-blue-50 rounded-lg p-6"
                            >
                                <h3 class="text-xl font-bold text-blue-900 mb-4"
                                :class="[
                          'transition-all duration-800 delay-600 transform',
                          missionVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                          ]">Mission</h3>
                                <p class="text-blue-800 leading-relaxed"
                                :class="[
                          'transition-all duration-800 delay-800 transform',
                          missionVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                          ]">
                                    To deliver credible, transparent, and accessible elections through the effective and efficient 
                                    implementation of electoral laws and the use of appropriate technology, ensuring the sovereign 
                                    will of the Filipino people is expressed through the ballot.
                                </p>
                            </div>
                            <div class="bg-green-50 rounded-lg p-6 vision-section animate-section"
                              >
                                <h3 class="text-xl font-bold text-green-900 mb-4"
                                :class="[
                            'transition-all duration-800 delay-600 transform',
                            visionVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                            ]">Vision</h3>
                                <p class="text-green-800 leading-relaxed"
                                :class="[
                            'transition-all duration-800 delay-800 transform',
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
        <h3 class="text-lg font-semibold text-gray-900 mb-1">Issuance of Police Clearance</h3>
        <p class="text-sm text-black">
            Used for employment, business requirements, travel, and other legal purposes.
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
        <h3 class="text-lg font-semibold text-gray-900 mb-1">Blotter and Complaint Recording</h3>
        <p class="text-sm text-black">
            Receiving and documenting reports of crimes, incidents, or disputes brought by the public.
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
        <h3 class="text-lg font-semibold text-gray-900 mb-1">Security Assistance and Police Visibility</h3>
        <p class="text-sm text-black">
            Deployment of police officers for community events, fiestas, and other gatherings to ensure peace and order.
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
        <h3 class="text-lg font-semibold text-gray-900 mb-1">Conduct of Community Outreach and Crime Prevention Seminars</h3>
        <p class="text-sm text-black">
            Organizing lectures and programs on anti-drug campaigns, crime prevention tips, and safety education.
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
        <h3 class="text-lg font-semibold text-gray-900 mb-1">Assistance in the Filing of Cases</h3>
        <p class="text-sm text-black">
            Helping victims and complainants prepare and file necessary documents and evidence for legal action.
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
        <h3 class="text-lg font-semibold text-gray-900 mb-1">Lost Items and Document Certification / Endorsement</h3>
        <p class="text-sm text-black">
            Issuing certifications for reported lost IDs, licenses, or other documents needed for replacement or legal purposes.
        </p>
      </div>
    </div>
  </div>
</div>



<!-- Organizational Chart Box -->
<div class="bg-white rounded-lg shadow-lg p-6 mb-6 chart-section animate-section"
:class="[
    'transition-all duration-800 delay-400 transform',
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
                <div class="lg:w-80 flex-shrink-0">
                    <RightSideBar/>
                </div>
            </div>
        </div>
    </div>

    <AgencyFooter/>
    <StandardFooter/>
    <BackToTop/>
</template>