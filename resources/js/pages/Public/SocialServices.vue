<script setup lang="ts">
import TopBar from './sections/TopBar.vue';
import MastHead from './sections/MastHead.vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import StandardFooter from './sections/StandardFooter.vue';
import RightSideBar from './sections/RightSideBar.vue';
import { ref } from 'vue';
import BackToTop from './sections/BackToTop.vue';

// Reactive data for social services
const selectedService = ref('all');

const socialServices = ref([
    {
        id: 'financial-assistance',
        title: 'Financial Assistance',
        description: 'Monetary support for medical expenses, education, and emergency needs',
        icon: '💰',
        requirements: ['Valid ID', 'Certificate of Indigency', 'Proof of income', 'Medical certificate (if applicable)'],
        duration: '5-7 business days',
        amount: '₱5,000 - ₱15,000'
    },
    {
        id: 'educational-support',
        title: 'Educational Support',
        description: 'Scholarship programs and educational assistance for deserving students',
        icon: '📚',
        requirements: ['Enrollment certificate', 'Good academic standing', 'Family income certificate', 'Barangay clearance'],
        duration: '10-15 business days',
        amount: '₱3,000 - ₱10,000 per semester'
    },
    {
        id: 'medical-assistance',
        title: 'Medical Assistance',
        description: 'Support for hospitalization, medicines, and medical procedures',
        icon: '🏥',
        requirements: ['Medical certificate', 'Hospital bill', 'Certificate of indigency', 'Valid ID'],
        duration: '3-5 business days',
        amount: '₱10,000 - ₱25,000'
    },
    {
        id: 'livelihood-support',
        title: 'Livelihood Support',
        description: 'Skills training and capital assistance for income-generating activities',
        icon: '🛠️',
        requirements: ['Livelihood proposal', 'Skills assessment', 'Business plan', 'Barangay endorsement'],
        duration: '15-20 business days',
        amount: '₱10,000 - ₱50,000'
    },
    {
        id: 'emergency-assistance',
        title: 'Emergency Assistance',
        description: 'Immediate support for disaster victims and emergency situations',
        icon: '🚨',
        requirements: ['Disaster report', 'Barangay certification', 'Valid ID', 'Photos of damage'],
        duration: '1-3 business days',
        amount: '₱5,000 - ₱20,000'
    },
    {
        id: 'senior-citizen-support',
        title: 'Senior Citizen Support',
        description: 'Special assistance and benefits for senior citizens',
        icon: '👴',
        requirements: ['Senior citizen ID', 'Age verification', 'Income certificate', 'Barangay clearance'],
        duration: '3-5 business days',
        amount: '₱2,000 - ₱8,000'
    }
]);

const socialPrograms = ref([
    {
        title: 'Pantawid Pamilyang Pilipino Program (4Ps)',
        description: 'Conditional cash transfer program for poor families',
        icon: '👨‍👩‍👧‍👦',
        status: 'Active',
        beneficiaries: '2,500 families'
    },
    {
        title: 'Social Pension for Indigent Senior Citizens',
        description: 'Monthly pension for indigent senior citizens',
        icon: '👴',
        status: 'Active',
        beneficiaries: '1,200 seniors'
    },
    {
        title: 'Sustainable Livelihood Program',
        description: 'Skills training and micro-enterprise development',
        icon: '💼',
        status: 'Active',
        beneficiaries: '800 individuals'
    },
    {
        title: 'Supplemental Feeding Program',
        description: 'Nutritional support for children and pregnant women',
        icon: '🍎',
        status: 'Active',
        beneficiaries: '3,000 children'
    },
    {
        title: 'Disaster Relief Operations',
        description: 'Emergency assistance during calamities and disasters',
        icon: '🌪️',
        status: 'Active',
        beneficiaries: 'All affected residents'
    },
    {
        title: 'Community Development Program',
        description: 'Infrastructure and community improvement projects',
        icon: '🏘️',
        status: 'Active',
        beneficiaries: 'All barangays'
    }
]);

const selectService = (serviceId: string) => {
    selectedService.value = serviceId;
};
</script>

<template>
    <TopBar/>
    <MastHead/>

    <div class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="grid lg:grid-cols-4 gap-8">
                <div class="lg:col-span-3">
                    <!-- Social Services Header -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h2 class="text-3xl font-bold text-gray-900 mb-6">Municipal Social Services</h2>
                        <div class="flex justify-center mb-8">
                            <div class="relative w-80 h-80">
                                <img 
                                    src="/images/social-services.jpg" 
                                    alt="Social Services" 
                                    class="w-full h-full object-cover rounded-lg"
                                />
                            </div>
                        </div>
                        
                        <!-- Social Services Description -->
                        <div class="bg-green-50 rounded-lg p-6 mb-6">
                            <h3 class="text-xl font-bold text-green-900 mb-4">About Our Social Services</h3>
                            <p class="text-green-800 leading-relaxed mb-4">
                                The Municipal Social Welfare and Development Office is dedicated to providing comprehensive social services 
                                that promote the well-being and development of all residents, especially the vulnerable and marginalized sectors 
                                of our community.
                            </p>
                            <p class="text-green-800 leading-relaxed">
                                We implement various programs and services designed to alleviate poverty, provide emergency assistance, 
                                support education, and enhance the quality of life for all our constituents.
                            </p>
                        </div>

                        <!-- Downloadable Forms -->
                        <div class="mt-8 text-center">
                            <a href="#" class="inline-block bg-green-600 text-white rounded-lg shadow-lg px-6 py-3 hover:bg-green-700 transition-colors">
                                Download Social Service Forms
                            </a>
                        </div>
                    </div>

                    <!-- Available Social Services -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Available Social Services</h3>
                        
                        <div class="grid md:grid-cols-2 gap-6">
                            <div 
                                v-for="service in socialServices" 
                                :key="service.id"
                                class="bg-gray-50 rounded-lg p-6 hover:shadow-md transition-shadow cursor-pointer"
                                @click="selectService(service.id)"
                            >
                                <div class="flex items-start space-x-4">
                                    <div class="text-3xl">{{ service.icon }}</div>
                                    <div class="flex-1">
                                        <h4 class="text-lg font-semibold text-gray-900 mb-2">{{ service.title }}</h4>
                                        <p class="text-gray-600 text-sm mb-3">{{ service.description }}</p>
                                        
                                        <div class="space-y-2 text-xs">
                                            <div class="flex justify-between">
                                                <span class="text-gray-500">Requirements:</span>
                                                <span class="text-gray-700">{{ service.requirements.join(', ') }}</span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span class="text-gray-500">Processing Time:</span>
                                                <span class="text-gray-700">{{ service.duration }}</span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span class="text-gray-500">Assistance Amount:</span>
                                                <span class="text-gray-700 font-medium">{{ service.amount }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Social Programs -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Social Programs & Initiatives</h3>
                        
                        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <div 
                                v-for="program in socialPrograms" 
                                :key="program.title"
                                class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-4 border border-green-200"
                            >
                                <div class="flex items-center space-x-3 mb-3">
                                    <div class="text-2xl">{{ program.icon }}</div>
                                    <div>
                                        <h4 class="font-semibold text-green-900">{{ program.title }}</h4>
                                        <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full">{{ program.status }}</span>
                                    </div>
                                </div>
                                <p class="text-sm text-green-800 mb-2">{{ program.description }}</p>
                                <p class="text-xs text-green-700"><strong>Beneficiaries:</strong> {{ program.beneficiaries }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Application Process -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Application Process</h3>
                        
                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h4 class="text-lg font-semibold text-gray-900 mb-4">Step-by-Step Process</h4>
                                <ol class="space-y-3 text-sm text-gray-700">
                                    <li class="flex items-start">
                                        <span class="bg-blue-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs mr-3 mt-0.5">1</span>
                                        <span>Visit the Municipal Social Welfare Office</span>
                                    </li>
                                    <li class="flex items-start">
                                        <span class="bg-blue-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs mr-3 mt-0.5">2</span>
                                        <span>Submit required documents and application form</span>
                                    </li>
                                    <li class="flex items-start">
                                        <span class="bg-blue-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs mr-3 mt-0.5">3</span>
                                        <span>Undergo assessment and interview</span>
                                    </li>
                                    <li class="flex items-start">
                                        <span class="bg-blue-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs mr-3 mt-0.5">4</span>
                                        <span>Wait for approval and processing</span>
                                    </li>
                                    <li class="flex items-start">
                                        <span class="bg-blue-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs mr-3 mt-0.5">5</span>
                                        <span>Receive assistance or benefits</span>
                                    </li>
                                </ol>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h4 class="text-lg font-semibold text-gray-900 mb-4">Required Documents</h4>
                                <ul class="space-y-2 text-sm text-gray-700">
                                    <li>• Valid government-issued ID</li>
                                    <li>• Certificate of Indigency from barangay</li>
                                    <li>• Proof of income or employment</li>
                                    <li>• Medical certificate (if applicable)</li>
                                    <li>• Barangay clearance</li>
                                    <li>• Recent 2x2 ID picture</li>
                                    <li>• Proof of residency</li>
                                    <li>• Additional documents as required</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Contact Information</h3>
                        
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900 mb-3">Municipal Social Welfare Office</h4>
                                <div class="space-y-2 text-sm text-gray-600">
                                    <p><strong>Address:</strong> Municipal Hall, Social Services Section</p>
                                    <p><strong>Phone:</strong> (054) 123-4568</p>
                                    <p><strong>Email:</strong> socialservices@municipality.gov.ph</p>
                                    <p><strong>Office Hours:</strong> Monday - Friday, 8:00 AM - 5:00 PM</p>
                                    <p><strong>Emergency:</strong> 24/7 Hotline Available</p>
                                </div>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900 mb-3">Social Welfare Personnel</h4>
                                <div class="space-y-2 text-sm text-gray-600">
                                    <p><strong>Municipal Social Welfare Officer:</strong> Ms. Ana Santos</p>
                                    <p><strong>Social Welfare Assistant:</strong> Mr. Juan Dela Cruz</p>
                                    <p><strong>Community Development Officer:</strong> Ms. Maria Reyes</p>
                                    <p><strong>Disaster Response Coordinator:</strong> Mr. Pedro Martinez</p>
                                    <p><strong>Program Coordinator:</strong> Ms. Rosa Garcia</p>
                                </div>
                            </div>
                        </div>

                        
                    </div>

                    <!-- Emergency Assistance -->
                    <div class="bg-red-50 rounded-lg p-8 mb-8">
                        <h3 class="text-2xl font-bold text-red-900 mb-6">Emergency Social Assistance</h3>
                        
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <h4 class="text-lg font-semibold text-red-900 mb-3">24/7 Emergency Hotline</h4>
                                <div class="space-y-2 text-sm text-red-800">
                                    <p><strong>Emergency Number:</strong> (054) 123-4568</p>
                                    <p><strong>Disaster Response:</strong> Available 24/7</p>
                                    <p><strong>Response Time:</strong> Within 30 minutes</p>
                                    <p><strong>Coverage:</strong> All barangays in the municipality</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Sidebar -->
                <div class="lg:col-span-1">
                    <RightSideBar/>
                </div>
            </div>
        </div>
    </div>

    <AgencyFooter/>
    <StandardFooter/>
    <BackToTop/>
</template>