<script setup lang="ts">
import TopBar from './sections/TopBar.vue';
import MastHead from './sections/MastHead.vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import StandardFooter from './sections/StandardFooter.vue';
import RightSideBar from './sections/RightSideBar.vue';
import { ref, computed, onMounted, onUnmounted } from 'vue';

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



const selectedCategory = ref('all');
const charterData = ref({
    'service-standards': [
        { title: 'Service Standards Overview', date: 'Updated 2024', type: 'PDF', size: '0.5 MB' },
        { title: 'Client Rights and Responsibilities', date: 'Updated 2024', type: 'PDF', size: '0.4 MB' },
        { title: 'Feedback and Complaints Procedure', date: 'Updated 2024', type: 'PDF', size: '0.3 MB' }
    ],
    'step-by-step': [
        { title: 'How to Avail of Services', date: 'Updated 2024', type: 'PDF', size: '0.7 MB' },
        { title: 'Service Flowchart', date: 'Updated 2024', type: 'PDF', size: '0.6 MB' },
        { title: 'Documentary Requirements', date: 'Updated 2024', type: 'PDF', size: '0.5 MB' }
    ],
    'forms': [
        { title: 'Service Request Form', date: 'Updated 2024', type: 'PDF', size: '0.2 MB' },
        { title: 'Feedback Form', date: 'Updated 2024', type: 'PDF', size: '0.2 MB' },
        { title: 'Complaint Form', date: 'Updated 2024', type: 'PDF', size: '0.2 MB' }
    ],
    'policies': [
        { title: 'Anti-Red Tape Act (RA 9485)', date: 'Updated 2024', type: 'PDF', size: '0.8 MB' },
        { title: 'Citizen’s Charter Ordinance', date: 'Updated 2024', type: 'PDF', size: '0.6 MB' }
    ]
});

const categories = [
    { id: 'all', name: 'All Documents', icon: '📋' },
    { id: 'service-standards', name: 'Service Standards', icon: '⭐' },
    { id: 'step-by-step', name: 'Step-by-Step Guide', icon: '📝' },
    { id: 'forms', name: 'Forms', icon: '📄' },
    { id: 'policies', name: 'Policies', icon: '⚖️' }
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
                    <!-- Citizens Charter Section -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h2 class="text-3xl font-bold text-gray-900 mb-6">Citizens Charter</h2>
                        <div class="flex justify-center mb-8">
                            <div class="relative w-80 h-80">
                                <img 
                                    src="/images/citizens-charter.png" 
                                    alt="Citizens Charter" 
                                    class="w-full h-full object-cover rounded-lg"
                                />
                            </div>
                        </div>
                        <!-- Charter Description -->
                        <div class="bg-gray-50 rounded-lg p-6 mb-6">
                            <h3 class="text-xl font-bold text-black mb-4">What is the Citizens Charter?</h3>
                            <p class="text-gray-800 leading-relaxed mb-4">
                                The Citizens Charter is an official document that communicates the services offered by the municipality, the step-by-step procedures for availing them, the requirements, processing times, and the responsible officials. It is mandated by Republic Act No. 9485 (Anti-Red Tape Act of 2007) to promote transparency, accountability, and efficient public service delivery.
                            </p>
                            <p class="text-gray-800 leading-relaxed">
                                The Charter empowers citizens by informing them of their rights, the standards of service they can expect, and the remedies available in case of service failures or complaints.
                            </p>
                        </div>
                        <!-- Legal Basis & Purpose -->
                        <div class="grid md:grid-cols-2 gap-6 mb-8">
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h4 class="text-lg font-semibold text-black mb-3">Legal Basis</h4>
                                <ul class="text-gray-800 space-y-2 text-sm">
                                    <li>• Republic Act No. 9485 (Anti-Red Tape Act of 2007)</li>
                                    <li>• DILG Memorandum Circulars</li>
                                    <li>• Local Government Code of 1991</li>
                                </ul>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h4 class="text-lg font-semibold text-black mb-3">Purpose</h4>
                                <ul class="text-gray-800 space-y-2 text-sm">
                                    <li>• Promote transparency and accountability</li>
                                    <li>• Ensure efficient and timely delivery of services</li>
                                    <li>• Empower citizens to demand quality service</li>
                                    <li>• Provide remedies for service failures</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Service Standards & Client Rights -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Service Standards & Client Rights</h3>
                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h4 class="text-lg font-semibold text-black mb-3">Service Standards</h4>
                                <ul class="text-gray-800 space-y-2 text-sm">
                                    <li>• Clear and simple procedures</li>
                                    <li>• Published requirements and fees</li>
                                    <li>• Reasonable processing times</li>
                                    <li>• Courteous and professional staff</li>
                                    <li>• Accessible service facilities</li>
                                </ul>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h4 class="text-lg font-semibold text-black mb-3">Client Rights</h4>
                                <ul class="text-gray-800 space-y-2 text-sm">
                                    <li>• Right to information</li>
                                    <li>• Right to prompt and efficient service</li>
                                    <li>• Right to file complaints and feedback</li>
                                    <li>• Right to fair and equal treatment</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Step-by-Step Guide -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">How to Avail of Services</h3>
                        <div class="space-y-6">
                            <div class="flex items-start space-x-4">
                                <div class="w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold flex-shrink-0">1</div>
                                <div class="flex-1">
                                    <h4 class="text-lg font-semibold text-gray-900 mb-2">Secure Requirements</h4>
                                    <p class="text-gray-600 text-sm">Gather all necessary documents and forms as listed in the Charter for your chosen service.</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-4">
                                <div class="w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold flex-shrink-0">2</div>
                                <div class="flex-1">
                                    <h4 class="text-lg font-semibold text-gray-900 mb-2">Proceed to the Service Counter</h4>
                                    <p class="text-gray-600 text-sm">Submit your documents to the designated service counter or online portal.</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-4">
                                <div class="w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold flex-shrink-0">3</div>
                                <div class="flex-1">
                                    <h4 class="text-lg font-semibold text-gray-900 mb-2">Processing & Evaluation</h4>
                                    <p class="text-gray-600 text-sm">Wait for the processing and evaluation of your request. Processing times are indicated in the Charter.</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-4">
                                <div class="w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold flex-shrink-0">4</div>
                                <div class="flex-1">
                                    <h4 class="text-lg font-semibold text-gray-900 mb-2">Receive Service or Document</h4>
                                    <p class="text-gray-600 text-sm">Once approved, receive your requested service or document. Provide feedback if desired.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Document Categories -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Charter Documents & Forms</h3>
                        <div class="flex flex-wrap gap-3 mb-6">
                            <button 
                                v-for="category in categories" 
                                :key="category.id"
                                @click="selectCategory(category.id)"
                                :class="[
                                    'px-4 py-2 rounded-lg text-sm font-medium transition-colors',
                                    selectedCategory === category.id 
                                        ? 'bg-blue-600 text-white' 
                                        : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
                                ]"
                            >
                                {{ category.icon }} {{ category.name }}
                            </button>
                        </div>
                        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <div 
                                v-for="(documents, categoryId) in charterData" 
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
                                            <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">{{ document.type }}</span>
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

                    <!-- Charter Statistics -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Charter Statistics</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                            <div class="text-center">
                                <div class="text-3xl font-bold text-blue-600 mb-2">30+</div>
                                <div class="text-sm text-gray-600">Services Covered</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-green-600 mb-2">100%</div>
                                <div class="text-sm text-gray-600">Compliance Rate</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-purple-600 mb-2">1-5</div>
                                <div class="text-sm text-gray-600">Processing Days</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-orange-600 mb-2">24/7</div>
                                <div class="text-sm text-gray-600">Access to Info</div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Feedback & Complaints</h3>
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900 mb-3">Public Assistance & Complaints Desk</h4>
                                <div class="space-y-2 text-sm text-gray-600">
                                    <p><strong>Email:</strong> citizens.charter@municipality.gov.ph</p>
                                    <p><strong>Phone:</strong> (054) 123-4570</p>
                                    <p><strong>Address:</strong> Municipal Hall, Public Assistance Desk</p>
                                    <p><strong>Office Hours:</strong> Monday - Friday, 8:00 AM - 5:00 PM</p>
                                </div>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900 mb-3">Submit Feedback or Complaint</h4>
                                <p class="text-sm text-gray-600 mb-4">
                                    Help us improve our services. Submit your feedback or complaint through our online portal.
                                </p>
                                <button class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                                    Submit Feedback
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
}</style>