<script setup lang="ts">
import TopBar from './sections/TopBar.vue';
import MastHead from './sections/MastHead.vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import StandardFooter from './sections/StandardFooter.vue';
import RightSideBar from './sections/RightSideBar.vue';
import { ref } from 'vue';
import BackToTop from './sections/BackToTop.vue';

// Reactive data for health services
const selectedService = ref('all');

const healthServices = ref([
    {
        id: 'medical-certificate',
        title: 'Health/Medical Certificate',
        description: 'Official medical certificates for employment, travel, and other requirements',
        icon: '🏥',
        requirements: ['Valid ID', 'Medical examination', 'Payment of fees'],
        duration: '1-2 business days',
        fee: '₱150.00'
    },
    {
        id: 'immunization',
        title: 'Immunization Services',
        description: 'Comprehensive vaccination programs for children and adults',
        icon: '💉',
        requirements: ['Child\'s health record', 'Parent\'s consent', 'No appointment needed'],
        duration: 'Same day service',
        fee: 'Free'
    },
    {
        id: 'dental',
        title: 'Dental Health Services',
        description: 'Basic dental care including cleaning, extraction, and oral health education',
        icon: '🦷',
        requirements: ['Registration', 'Health assessment', 'Appointment scheduling'],
        duration: '30-60 minutes',
        fee: 'Free for indigent patients'
    },
    {
        id: 'laboratory',
        title: 'Laboratory and Medical Examinations',
        description: 'Basic laboratory tests and medical examinations for health assessment',
        icon: '🔬',
        requirements: ['Doctor\'s request', 'Fasting (if required)', 'Valid ID'],
        duration: 'Same day to 3 days',
        fee: '₱200-500 depending on test'
    },
    {
        id: 'medicines',
        title: 'Free Medicines',
        description: 'Essential medicines provided free of charge to qualified patients',
        icon: '💊',
        requirements: ['Medical prescription', 'Indigent certificate', 'Valid ID'],
        duration: 'Same day service',
        fee: 'Free'
    }
]);

const healthPrograms = ref([
    {
        title: 'Maternal and Child Health',
        description: 'Prenatal care, delivery assistance, and child immunization programs',
        icon: '👶',
        status: 'Active'
    },
    {
        title: 'Family Planning',
        description: 'Contraceptive services and family planning education',
        icon: '👨‍👩‍👧‍👦',
        status: 'Active'
    },
    {
        title: 'Tuberculosis Control',
        description: 'TB screening, treatment, and monitoring programs',
        icon: '🫁',
        status: 'Active'
    },
    {
        title: 'Nutrition Program',
        description: 'Nutritional assessment and feeding programs for children',
        icon: '🥗',
        status: 'Active'
    },
    {
        title: 'Mental Health Support',
        description: 'Mental health counseling and psychological support services',
        icon: '🧠',
        status: 'Active'
    },
    {
        title: 'Environmental Health',
        description: 'Sanitation inspection and environmental health monitoring',
        icon: '🌿',
        status: 'Active'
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
                    <!-- Health Services Header -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h2 class="text-3xl font-bold text-gray-900 mb-6">Municipal Health Services</h2>
                        <div class="flex justify-center mb-8">
                            <div class="relative w-80 h-80">
                                <img 
                                    src="/images/Health-Services.jpg" 
                                    alt="Health Services" 
                                    class="w-full h-full object-cover rounded-lg"
                                />
                            </div>
                        </div>
                        
                        <!-- Health Services Description -->
                        <div class="bg-blue-50 rounded-lg p-6 mb-6">
                            <h3 class="text-xl font-bold text-blue-900 mb-4">About Our Health Services</h3>
                            <p class="text-blue-800 leading-relaxed mb-4">
                                The Municipal Health Office is committed to providing comprehensive, accessible, and quality healthcare services 
                                to all residents of our municipality. Our dedicated team of healthcare professionals works tirelessly to promote 
                                health, prevent diseases, and ensure the well-being of our community.
                            </p>
                            <p class="text-blue-800 leading-relaxed">
                                We offer a wide range of medical services, from basic health consultations to specialized programs, 
                                all designed to meet the diverse healthcare needs of our population.
                            </p>
                        </div>
                        <!-- Downloadable Forms -->
                        <div class="mt-8 text-center">
                            <a href="#" class="inline-block bg-blue-600 text-white rounded-lg shadow-lg px-6 py-3 hover:bg-blue-700 transition-colors">
                                Download Health Service Forms
                            </a>
                        </div>
                    </div>

                    <!-- Available Health Services -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Available Health Services</h3>
                        
                        <div class="grid md:grid-cols-2 gap-6">
                            <div 
                                v-for="service in healthServices" 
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
                                                <span class="text-gray-500">Fee:</span>
                                                <span class="text-gray-700 font-medium">{{ service.fee }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Health Programs -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Health Programs & Initiatives</h3>
                        
                        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <div 
                                v-for="program in healthPrograms" 
                                :key="program.title"
                                class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-4 border border-blue-200"
                            >
                                <div class="flex items-center space-x-3 mb-3">
                                    <div class="text-2xl">{{ program.icon }}</div>
                                    <div>
                                        <h4 class="font-semibold text-blue-900">{{ program.title }}</h4>
                                        <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full">{{ program.status }}</span>
                                    </div>
                                </div>
                                <p class="text-sm text-blue-800">{{ program.description }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Medical Facilities -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Medical Facilities & Equipment</h3>
                        
                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h4 class="text-lg font-semibold text-gray-900 mb-4">Available Equipment</h4>
                                <ul class="space-y-2 text-sm text-gray-700">
                                    <li>• Blood pressure monitors and stethoscopes</li>
                                    <li>• Digital weighing scales and height meters</li>
                                    <li>• Basic laboratory equipment</li>
                                    <li>• Dental chairs and equipment</li>
                                    <li>• Refrigerators for vaccine storage</li>
                                    <li>• Emergency medical supplies</li>
                                </ul>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h4 class="text-lg font-semibold text-gray-900 mb-4">Facility Features</h4>
                                <ul class="space-y-2 text-sm text-gray-700">
                                    <li>• Clean and well-maintained consultation rooms</li>
                                    <li>• Separate waiting areas for different services</li>
                                    <li>• Accessible facilities for persons with disabilities</li>
                                    <li>• Proper ventilation and lighting</li>
                                    <li>• Emergency exit and safety equipment</li>
                                    <li>• Parking space for patients</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Contact Information -->
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Contact Information</h3>
                        
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900 mb-3">Municipal Health Office</h4>
                                <div class="space-y-2 text-sm text-gray-600">
                                    <p><strong>Address:</strong> Municipal Hall, Health Services Section</p>
                                    <p><strong>Phone:</strong> (054) 123-4567</p>
                                    <p><strong>Email:</strong> health@municipality.gov.ph</p>
                                    <p><strong>Office Hours:</strong> Monday - Friday, 8:00 AM - 5:00 PM</p>
                                    <p><strong>Emergency:</strong> 24/7 Hotline Available</p>
                                </div>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900 mb-3">Health Personnel</h4>
                                <div class="space-y-2 text-sm text-gray-600">
                                    <p><strong>Municipal Health Officer:</strong> Dr. Maria Santos</p>
                                    <p><strong>Public Health Nurse:</strong> Nurse Juan Dela Cruz</p>
                                    <p><strong>Dental Officer:</strong> Dr. Ana Reyes</p>
                                    <p><strong>Medical Technologist:</strong> Tech. Pedro Martinez</p>
                                    <p><strong>Midwife:</strong> Midwife Rosa Garcia</p>
                                </div>
                            </div>
                        </div>

                        
                    </div>
                    <!-- Emergency Services -->
                    <div class="bg-red-50 rounded-lg p-8 mb-8">
                        <h3 class="text-2xl font-bold text-red-900 mb-6">Emergency Health Services</h3>
                        
                        <div class="grid md:grid-cols-2 gap-6 ">
                            <div>
                                <h4 class="text-lg font-semibold text-red-900 mb-3 ">24/7 Emergency Hotline</h4>
                                <div class="space-y-2 text-sm text-red-800">
                                    <p><strong>Emergency Number:</strong> (054) 123-4567</p>
                                    <p><strong>Ambulance Service:</strong> Available 24/7</p>
                                    <p><strong>Response Time:</strong> Within 15 minutes</p>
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