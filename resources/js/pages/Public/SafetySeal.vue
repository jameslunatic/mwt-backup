<script setup lang="ts">
import TopBar from './sections/TopBar.vue';
import MastHead from './sections/MastHead.vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import StandardFooter from './sections/StandardFooter.vue';
import RightSideBar from './sections/RightSideBar.vue';
import { ref, onMounted, onUnmounted } from 'vue';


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
  }},)

// Reactive data for safety seal documents
const selectedCategory = ref('all');
const safetySealData = ref({
    'safety-protocols': [
        { title: 'COVID-19 Safety Protocols Guide', date: 'Updated 2024', type: 'PDF', size: '1.2 MB' },
        { title: 'Health and Safety Standards Manual', date: 'Updated 2024', type: 'PDF', size: '2.1 MB' },
        { title: 'Sanitation and Disinfection Guidelines', date: 'Updated 2024', type: 'PDF', size: '0.8 MB' },
        { title: 'Social Distancing Implementation Guide', date: 'Updated 2024', type: 'PDF', size: '0.9 MB' }
    ],
    'certification': [
        { title: 'Safety Seal Application Form', date: 'Updated 2024', type: 'PDF', size: '0.5 MB' },
        { title: 'Safety Seal Certification Checklist', date: 'Updated 2024', type: 'PDF', size: '0.7 MB' },
        { title: 'Safety Seal Renewal Process', date: 'Updated 2024', type: 'PDF', size: '0.6 MB' },
        { title: 'Safety Seal Display Guidelines', date: 'Updated 2024', type: 'PDF', size: '0.4 MB' }
    ],
    'inspection': [
        { title: 'Safety Inspection Checklist', date: 'Updated 2024', type: 'PDF', size: '1.0 MB' },
        { title: 'Health Inspection Requirements', date: 'Updated 2024', type: 'PDF', size: '0.8 MB' },
        { title: 'Facility Safety Assessment Form', date: 'Updated 2024', type: 'PDF', size: '0.9 MB' },
        { title: 'Compliance Monitoring Report', date: 'Updated 2024', type: 'PDF', size: '0.7 MB' }
    ],
    'training': [
        { title: 'Staff Safety Training Manual', date: 'Updated 2024', type: 'PDF', size: '2.5 MB' },
        { title: 'COVID-19 Awareness Training', date: 'Updated 2024', type: 'PDF', size: '1.8 MB' },
        { title: 'Emergency Response Procedures', date: 'Updated 2024', type: 'PDF', size: '1.3 MB' },
        { title: 'Health Protocol Training Guide', date: 'Updated 2024', type: 'PDF', size: '1.6 MB' }
    ],
    'compliance': [
        { title: 'Safety Seal Compliance Report', date: 'Updated 2024', type: 'PDF', size: '0.8 MB' },
        { title: 'Health Standards Compliance Checklist', date: 'Updated 2024', type: 'PDF', size: '0.6 MB' },
        { title: 'Safety Violation Report Form', date: 'Updated 2024', type: 'PDF', size: '0.5 MB' },
        { title: 'Compliance Monitoring Guidelines', date: 'Updated 2024', type: 'PDF', size: '0.9 MB' }
    ]
});

const categories = [
    { id: 'all', name: 'All Documents', icon: '📋' },
    { id: 'safety-protocols', name: 'Safety Protocols', icon: '🛡️' },
    { id: 'certification', name: 'Certification', icon: '🏆' },
    { id: 'inspection', name: 'Inspection', icon: '🔍' },
    { id: 'training', name: 'Training', icon: '📚' },
    { id: 'compliance', name: 'Compliance', icon: '✅' }
];

const selectCategory = (categoryId: string) => {
    selectedCategory.value = categoryId;
};

onUnmounted(() => {
  window.removeEventListener('scroll', handleScroll)
})
</script>

<template>
    <TopBar/>
    <MastHead/>

    <div class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="grid lg:grid-cols-4 gap-8">
                <div class="lg:col-span-3">
                    <!-- Safety Seal Section -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h2 class="text-3xl font-bold text-gray-900 mb-6">Safety Seal</h2>
                        <div class="flex justify-center mb-8">
                            <div class="relative w-80 h-80">
                                <img 
                                    src="/images/Safety-seal.png" 
                                    alt="Safety Seal" 
                                    class="w-full h-full object-cover rounded-lg"
                                />
                            </div>
                        </div>
                        
                        <!-- Safety Seal Description -->
                        <div class="bg-gray-50 rounded-lg p-6 mb-6">
                            <h3 class="text-xl font-bold text-black mb-4">About the Safety Seal</h3>
                            <p class="text-gray-800 leading-relaxed mb-4">
                                The Safety Seal is a certification program that recognizes establishments and businesses 
                                that have implemented proper health and safety protocols in compliance with government 
                                guidelines. This seal demonstrates a commitment to protecting the health and well-being 
                                of customers, employees, and the community.
                            </p>
                            <p class="text-gray-800 leading-relaxed">
                                The Safety Seal program ensures that establishments maintain high standards of cleanliness, 
                                proper health protocols, and safety measures. It builds public confidence and promotes 
                                safe business operations in our municipality.
                            </p>
                        </div>

                        <!-- Safety Seal Benefits -->
                        <div class="grid md:grid-cols-2 gap-6 mb-8">
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h4 class="text-lg font-semibold text-black mb-3">Benefits of Safety Seal</h4>
                                <ul class="text-gray-800 space-y-2 text-sm">
                                    <li>• Builds customer confidence and trust</li>
                                    <li>• Demonstrates commitment to safety</li>
                                    <li>• Compliance with government regulations</li>
                                    <li>• Enhanced business reputation</li>
                                    <li>• Priority in government programs</li>
                                    <li>• Reduced health and safety risks</li>
                                </ul>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h4 class="text-lg font-semibold text-black mb-3">Safety Requirements</h4>
                                <ul class="text-gray-800 space-y-2 text-sm">
                                    <li>• COVID-19 safety protocols</li>
                                    <li>• Proper sanitation and disinfection</li>
                                    <li>• Social distancing measures</li>
                                    <li>• Health screening procedures</li>
                                    <li>• Emergency response plans</li>
                                    <li>• Staff safety training</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Safety Seal Process -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Safety Seal Application Process</h3>
                        
                        <div class="space-y-6">
                            <!-- Step 1 -->
                            <div class="flex items-start space-x-4">
                                <div class="w-8 h-8 bg-green-600 text-white rounded-full flex items-center justify-center text-sm font-bold flex-shrink-0">
                                    1
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-lg font-semibold text-gray-900 mb-2">Implement Safety Protocols</h4>
                                    <p class="text-gray-600 text-sm">
                                        Establish and implement comprehensive health and safety protocols including 
                                        COVID-19 prevention measures, sanitation procedures, and emergency response plans.
                                    </p>
                                </div>
                            </div>

                            <!-- Step 2 -->
                            <div class="flex items-start space-x-4">
                                <div class="w-8 h-8 bg-green-600 text-white rounded-full flex items-center justify-center text-sm font-bold flex-shrink-0">
                                    2
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-lg font-semibold text-gray-900 mb-2">Submit Application</h4>
                                    <p class="text-gray-600 text-sm">
                                        Complete the Safety Seal application form and submit required documentation 
                                        including safety protocols, training records, and compliance certificates.
                                    </p>
                                </div>
                            </div>

                            <!-- Step 3 -->
                            <div class="flex items-start space-x-4">
                                <div class="w-8 h-8 bg-green-600 text-white rounded-full flex items-center justify-center text-sm font-bold flex-shrink-0">
                                    3
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-lg font-semibold text-gray-900 mb-2">Safety Inspection</h4>
                                    <p class="text-gray-600 text-sm">
                                        Municipal health and safety inspectors will conduct on-site evaluation 
                                        to verify compliance with safety standards and protocols.
                                    </p>
                                </div>
                            </div>

                            <!-- Step 4 -->
                            <div class="flex items-start space-x-4">
                                <div class="w-8 h-8 bg-green-600 text-white rounded-full flex items-center justify-center text-sm font-bold flex-shrink-0">
                                    4
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-lg font-semibold text-gray-900 mb-2">Receive Safety Seal</h4>
                                    <p class="text-gray-600 text-sm">
                                        Upon successful inspection and compliance verification, receive the Safety Seal 
                                        certificate and display materials for public visibility.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Document Categories -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Safety Seal Documents</h3>
                        
                        <!-- Category Filter -->
                        <div class="flex flex-wrap gap-3 mb-6">
                            <button 
                                v-for="category in categories" 
                                :key="category.id"
                                @click="selectCategory(category.id)"
                                :class="[
                                    'px-4 py-2 rounded-lg text-sm font-medium transition-colors',
                                    selectedCategory === category.id 
                                        ? 'bg-green-600 text-white' 
                                        : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
                                ]"
                            >
                                {{ category.icon }} {{ category.name }}
                            </button>
                        </div>

                        <!-- Documents Grid -->
                        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <div 
                                v-for="(documents, categoryId) in safetySealData" 
                                :key="categoryId"
                                v-show="selectedCategory === 'all' || selectedCategory === categoryId"
                            >
                                <div 
                                    v-for="(document, index) in documents" 
                                    :key="index"
                                    class="bg-gray-50 rounded-lg p-4 hover:shadow-md transition-shadow cursor-pointer"
                                >
                                    <div class="flex items-start justify-between mb-3">
                                        <div class="flex-1">
                                            <h4 class="text-sm font-semibold text-gray-900 mb-1">{{ document.title }}</h4>
                                            <p class="text-xs text-gray-500">{{ document.date }}</p>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded">{{ document.type }}</span>
                                            <span class="text-xs text-gray-500">{{ document.size }}</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <button class="text-xs text-blue-600 hover:text-blue-800 font-medium">
                                            View Document
                                        </button>
                                        <button class="text-xs text-green-600 hover:text-green-800 font-medium">
                                            Download
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Safety Seal Statistics -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Safety Seal Statistics</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                            <div class="text-center">
                                <div class="text-3xl font-bold text-green-600 mb-2">850</div>
                                <div class="text-sm text-gray-600">Certified Establishments</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-blue-600 mb-2">98%</div>
                                <div class="text-sm text-gray-600">Compliance Rate</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-purple-600 mb-2">2-3</div>
                                <div class="text-sm text-gray-600">Processing Days</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-orange-600 mb-2">24/7</div>
                                <div class="text-sm text-gray-600">Safety Monitoring</div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Contact Information</h3>
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900 mb-3">Health and Safety Office</h4>
                                <div class="space-y-2 text-sm text-gray-600">
                                    <p><strong>Email:</strong> safety.seal@municipality.gov.ph</p>
                                    <p><strong>Phone:</strong> (054) 123-4569</p>
                                    <p><strong>Address:</strong> Municipal Hall, Health and Safety Office</p>
                                    <p><strong>Office Hours:</strong> Monday - Friday, 8:00 AM - 5:00 PM</p>
                                </div>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900 mb-3">Online Application</h4>
                                <p class="text-sm text-gray-600 mb-4">
                                    Apply for Safety Seal certification online through our health and safety portal.
                                </p>
                                <button class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-green-700 transition-colors">
                                    Apply Online
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <RightSideBar/>
            </div>
        </div>   
    </div>

    <AgencyFooter/>
    <StandardFooter/>

      <!-- Back to Top Button -->
  <transition name="fade">
    <button
      v-if="showBackToTop"
      @click="scrollToTop"
      class="fixed bottom-8 right-8 z-50 p-3 bg-blue-600 text-white rounded-full shadow-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-transform transform hover:scale-110"
      aria-label="Go to top"
    >
      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
      </svg>
    </button>
  </transition>
</template>

<style>
/* Back to Top button transitions */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>