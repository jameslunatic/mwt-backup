<script setup lang="ts">
import { onMounted, onUnmounted, ref } from 'vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import MastHead from './sections/MastHead.vue';
import RightSideBar from './sections/RightSideBar.vue';
import StandardFooter from './sections/StandardFooter.vue';
import TopBar from './sections/TopBar.vue';

const showBackToTop = ref(false);

const handleScroll = () => {
    if (window.scrollY > 400) {
        showBackToTop.value = true;
    } else {
        showBackToTop.value = false;
    }
};

const scrollToTop = () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
};

// Intersection Observer for scroll animations
onMounted(() => {
    window.addEventListener('scroll', handleScroll);

    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px',
    };
});

// Reactive data for safety seal documents
const selectedCategory = ref('all');
const safetySealData = ref({
    'safety-protocols': [
        { title: 'COVID-19 Safety Protocols Guide', date: 'Updated 2024', type: 'PDF', size: '1.2 MB' },
        { title: 'Health and Safety Standards Manual', date: 'Updated 2024', type: 'PDF', size: '2.1 MB' },
        { title: 'Sanitation and Disinfection Guidelines', date: 'Updated 2024', type: 'PDF', size: '0.8 MB' },
        { title: 'Social Distancing Implementation Guide', date: 'Updated 2024', type: 'PDF', size: '0.9 MB' },
    ],
    certification: [
        { title: 'Safety Seal Application Form', date: 'Updated 2024', type: 'PDF', size: '0.5 MB' },
        { title: 'Safety Seal Certification Checklist', date: 'Updated 2024', type: 'PDF', size: '0.7 MB' },
        { title: 'Safety Seal Renewal Process', date: 'Updated 2024', type: 'PDF', size: '0.6 MB' },
        { title: 'Safety Seal Display Guidelines', date: 'Updated 2024', type: 'PDF', size: '0.4 MB' },
    ],
    inspection: [
        { title: 'Safety Inspection Checklist', date: 'Updated 2024', type: 'PDF', size: '1.0 MB' },
        { title: 'Health Inspection Requirements', date: 'Updated 2024', type: 'PDF', size: '0.8 MB' },
        { title: 'Facility Safety Assessment Form', date: 'Updated 2024', type: 'PDF', size: '0.9 MB' },
        { title: 'Compliance Monitoring Report', date: 'Updated 2024', type: 'PDF', size: '0.7 MB' },
    ],
    training: [
        { title: 'Staff Safety Training Manual', date: 'Updated 2024', type: 'PDF', size: '2.5 MB' },
        { title: 'COVID-19 Awareness Training', date: 'Updated 2024', type: 'PDF', size: '1.8 MB' },
        { title: 'Emergency Response Procedures', date: 'Updated 2024', type: 'PDF', size: '1.3 MB' },
        { title: 'Health Protocol Training Guide', date: 'Updated 2024', type: 'PDF', size: '1.6 MB' },
    ],
    compliance: [
        { title: 'Safety Seal Compliance Report', date: 'Updated 2024', type: 'PDF', size: '0.8 MB' },
        { title: 'Health Standards Compliance Checklist', date: 'Updated 2024', type: 'PDF', size: '0.6 MB' },
        { title: 'Safety Violation Report Form', date: 'Updated 2024', type: 'PDF', size: '0.5 MB' },
        { title: 'Compliance Monitoring Guidelines', date: 'Updated 2024', type: 'PDF', size: '0.9 MB' },
    ],
});

const categories = [
    { id: 'all', name: 'All Documents', icon: '📋' },
    { id: 'safety-protocols', name: 'Safety Protocols', icon: '🛡️' },
    { id: 'certification', name: 'Certification', icon: '🏆' },
    { id: 'inspection', name: 'Inspection', icon: '🔍' },
    { id: 'training', name: 'Training', icon: '📚' },
    { id: 'compliance', name: 'Compliance', icon: '✅' },
];

const selectCategory = (categoryId: string) => {
    selectedCategory.value = categoryId;
};

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll);
});
</script>

<template>
    <TopBar />
    <MastHead />

    <div class="bg-gray-50 py-16">
        <div class="container mx-auto px-4">
            <div class="grid gap-8 lg:grid-cols-4">
                <div class="lg:col-span-3">
                    <!-- Safety Seal Section -->
                    <div class="mb-8 rounded-lg bg-white p-8 shadow-lg">
                        <h2 class="mb-6 text-3xl font-bold text-gray-900">Safety Seal</h2>
                        <div class="mb-8 flex justify-center">
                            <div class="relative h-80">
                                <img src="/images/Safety-seal.png" alt="Safety Seal" class="h-full w-full rounded-lg object-cover" />
                            </div>
                        </div>

                        <!-- Safety Seal Description -->
                        <div class="mb-6 rounded-lg bg-gray-50 p-6">
                            <h3 class="mb-4 text-xl font-bold text-black">About the Safety Seal</h3>
                            <p class="mb-4 leading-relaxed text-gray-800">
                                The Safety Seal is a certification program that recognizes establishments and businesses that have implemented proper
                                health and safety protocols in compliance with government guidelines. This seal demonstrates a commitment to
                                protecting the health and well-being of customers, employees, and the community.
                            </p>
                            <p class="leading-relaxed text-gray-800">
                                The Safety Seal program ensures that establishments maintain high standards of cleanliness, proper health protocols,
                                and safety measures. It builds public confidence and promotes safe business operations in our municipality.
                            </p>
                        </div>

                        <!-- Safety Seal Benefits -->
                        <div class="mb-8 grid gap-6 md:grid-cols-2">
                            <div class="rounded-lg bg-gray-50 p-6">
                                <h4 class="mb-3 text-lg font-semibold text-black">Benefits of Safety Seal</h4>
                                <ul class="space-y-2 text-sm text-gray-800">
                                    <li>• Builds customer confidence and trust</li>
                                    <li>• Demonstrates commitment to safety</li>
                                    <li>• Compliance with government regulations</li>
                                    <li>• Enhanced business reputation</li>
                                    <li>• Priority in government programs</li>
                                    <li>• Reduced health and safety risks</li>
                                </ul>
                            </div>
                            <div class="rounded-lg bg-gray-50 p-6">
                                <h4 class="mb-3 text-lg font-semibold text-black">Safety Requirements</h4>
                                <ul class="space-y-2 text-sm text-gray-800">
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
                    <div class="mb-8 rounded-lg bg-white p-8 shadow-lg">
                        <h3 class="mb-6 text-2xl font-bold text-gray-900">Safety Seal Application Process</h3>

                        <div class="space-y-6">
                            <!-- Step 1 -->
                            <div class="flex items-start space-x-4">
                                <div
                                    class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-green-600 text-sm font-bold text-white"
                                >
                                    1
                                </div>
                                <div class="flex-1">
                                    <h4 class="mb-2 text-lg font-semibold text-gray-900">Implement Safety Protocols</h4>
                                    <p class="text-sm text-gray-600">
                                        Establish and implement comprehensive health and safety protocols including COVID-19 prevention measures,
                                        sanitation procedures, and emergency response plans.
                                    </p>
                                </div>
                            </div>

                            <!-- Step 2 -->
                            <div class="flex items-start space-x-4">
                                <div
                                    class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-green-600 text-sm font-bold text-white"
                                >
                                    2
                                </div>
                                <div class="flex-1">
                                    <h4 class="mb-2 text-lg font-semibold text-gray-900">Submit Application</h4>
                                    <p class="text-sm text-gray-600">
                                        Complete the Safety Seal application form and submit required documentation including safety protocols,
                                        training records, and compliance certificates.
                                    </p>
                                </div>
                            </div>

                            <!-- Step 3 -->
                            <div class="flex items-start space-x-4">
                                <div
                                    class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-green-600 text-sm font-bold text-white"
                                >
                                    3
                                </div>
                                <div class="flex-1">
                                    <h4 class="mb-2 text-lg font-semibold text-gray-900">Safety Inspection</h4>
                                    <p class="text-sm text-gray-600">
                                        Municipal health and safety inspectors will conduct on-site evaluation to verify compliance with safety
                                        standards and protocols.
                                    </p>
                                </div>
                            </div>

                            <!-- Step 4 -->
                            <div class="flex items-start space-x-4">
                                <div
                                    class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-green-600 text-sm font-bold text-white"
                                >
                                    4
                                </div>
                                <div class="flex-1">
                                    <h4 class="mb-2 text-lg font-semibold text-gray-900">Receive Safety Seal</h4>
                                    <p class="text-sm text-gray-600">
                                        Upon successful inspection and compliance verification, receive the Safety Seal certificate and display
                                        materials for public visibility.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Document Categories -->
                    <div class="mb-8 rounded-lg bg-white p-8 shadow-lg">
                        <h3 class="mb-6 text-2xl font-bold text-gray-900">Safety Seal Documents</h3>

                        <!-- Category Filter -->
                        <div class="mb-6 flex flex-wrap gap-3">
                            <button
                                v-for="category in categories"
                                :key="category.id"
                                @click="selectCategory(category.id)"
                                :class="[
                                    'rounded-lg px-4 py-2 text-sm font-medium transition-colors',
                                    selectedCategory === category.id ? 'bg-green-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200',
                                ]"
                            >
                                {{ category.icon }} {{ category.name }}
                            </button>
                        </div>

                        <!-- Documents Grid -->
                        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                            <div
                                v-for="(documents, categoryId) in safetySealData"
                                :key="categoryId"
                                v-show="selectedCategory === 'all' || selectedCategory === categoryId"
                            >
                                <div
                                    v-for="(document, index) in documents"
                                    :key="index"
                                    class="cursor-pointer rounded-lg bg-gray-50 p-4 transition-shadow hover:shadow-md"
                                >
                                    <div class="mb-3 flex items-start justify-between">
                                        <div class="flex-1">
                                            <h4 class="mb-1 text-sm font-semibold text-gray-900">{{ document.title }}</h4>
                                            <p class="text-xs text-gray-500">{{ document.date }}</p>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <span class="rounded bg-green-100 px-2 py-1 text-xs text-green-800">{{ document.type }}</span>
                                            <span class="text-xs text-gray-500">{{ document.size }}</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <button class="text-xs font-medium text-blue-600 hover:text-blue-800">View Document</button>
                                        <button class="text-xs font-medium text-green-600 hover:text-green-800">Download</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Safety Seal Statistics -->
                    <div class="mb-8 rounded-lg bg-white p-8 shadow-lg">
                        <h3 class="mb-6 text-2xl font-bold text-gray-900">Safety Seal Statistics</h3>
                        <div class="grid grid-cols-2 gap-6 md:grid-cols-4">
                            <div class="text-center">
                                <div class="mb-2 text-3xl font-bold text-green-600">850</div>
                                <div class="text-sm text-gray-600">Certified Establishments</div>
                            </div>
                            <div class="text-center">
                                <div class="mb-2 text-3xl font-bold text-blue-600">98%</div>
                                <div class="text-sm text-gray-600">Compliance Rate</div>
                            </div>
                            <div class="text-center">
                                <div class="mb-2 text-3xl font-bold text-purple-600">2-3</div>
                                <div class="text-sm text-gray-600">Processing Days</div>
                            </div>
                            <div class="text-center">
                                <div class="mb-2 text-3xl font-bold text-orange-600">24/7</div>
                                <div class="text-sm text-gray-600">Safety Monitoring</div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="rounded-lg bg-white p-8 shadow-lg">
                        <h3 class="mb-6 text-2xl font-bold text-gray-900">Contact Information</h3>
                        <div class="grid gap-6 md:grid-cols-2">
                            <div>
                                <h4 class="mb-3 text-lg font-semibold text-gray-900">Health and Safety Office</h4>
                                <div class="space-y-2 text-sm text-gray-600">
                                    <p><strong>Email:</strong> safety.seal@municipality.gov.ph</p>
                                    <p><strong>Phone:</strong> (054) 123-4569</p>
                                    <p><strong>Address:</strong> Municipal Hall, Health and Safety Office</p>
                                    <p><strong>Office Hours:</strong> Monday - Friday, 8:00 AM - 5:00 PM</p>
                                </div>
                            </div>
                            <div>
                                <h4 class="mb-3 text-lg font-semibold text-gray-900">Online Application</h4>
                                <p class="mb-4 text-sm text-gray-600">
                                    Apply for Safety Seal certification online through our health and safety portal.
                                </p>
                                <button class="rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-green-700">
                                    Apply Online
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <RightSideBar />
            </div>
        </div>
    </div>

    <AgencyFooter />
    <StandardFooter />

    <!-- Back to Top Button -->
    <transition name="fade">
        <button
            v-if="showBackToTop"
            @click="scrollToTop"
            class="fixed right-8 bottom-8 z-50 transform rounded-full bg-blue-600 p-3 text-white shadow-lg transition-transform hover:scale-110 hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none"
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
