<script setup lang="ts">
import TopBar from './sections/TopBar.vue';
import MastHead from './sections/MastHead.vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import StandardFooter from './sections/StandardFooter.vue';
import RightSideBar from './sections/RightSideBar.vue';
import { ref } from 'vue';
import BackToTop from './sections/BackToTop.vue';




// Reactive data for registration documents
const selectedCategory = ref('all');
const registrationData = ref({
    'business-registration': [
        { title: 'Business Registration Form', date: 'Updated 2024', type: 'PDF', size: '0.5 MB' },
        { title: 'Certificate of Registration Template', date: 'Updated 2024', type: 'PDF', size: '0.8 MB' },
        { title: 'Business Permit Application Guide', date: 'Updated 2024', type: 'PDF', size: '1.2 MB' },
        { title: 'Registration Requirements Checklist', date: 'Updated 2024', type: 'PDF', size: '0.3 MB' }
    ],
    'requirements': [
        { title: 'Barangay Clearance Application', date: 'Updated 2024', type: 'PDF', size: '0.4 MB' },
        { title: 'Community Tax Certificate (CEDULA)', date: 'Updated 2024', type: 'PDF', size: '0.6 MB' },
        { title: 'Fire Safety Inspection Certificate', date: 'Updated 2024', type: 'PDF', size: '0.7 MB' },
        { title: 'Sanitary Permit Application', date: 'Updated 2024', type: 'PDF', size: '0.5 MB' }
    ],
    'fees': [
        { title: 'Business Registration Fee Schedule', date: 'Updated 2024', type: 'PDF', size: '0.8 MB' },
        { title: 'Municipal Tax Rates and Fees', date: 'Updated 2024', type: 'PDF', size: '1.1 MB' },
        { title: 'Payment Procedures and Methods', date: 'Updated 2024', type: 'PDF', size: '0.9 MB' },
        { title: 'Fee Exemptions and Discounts', date: 'Updated 2024', type: 'PDF', size: '0.6 MB' }
    ],
    'procedures': [
        { title: 'Step-by-Step Registration Process', date: 'Updated 2024', type: 'PDF', size: '1.5 MB' },
        { title: 'Online Registration Guide', date: 'Updated 2024', type: 'PDF', size: '2.1 MB' },
        { title: 'Document Processing Timeline', date: 'Updated 2024', type: 'PDF', size: '0.8 MB' },
        { title: 'Appeal and Grievance Procedures', date: 'Updated 2024', type: 'PDF', size: '1.0 MB' }
    ],
    'renewal': [
        { title: 'Business Permit Renewal Form', date: 'Updated 2024', type: 'PDF', size: '0.7 MB' },
        { title: 'Annual Renewal Requirements', date: 'Updated 2024', type: 'PDF', size: '0.9 MB' },
        { title: 'Late Renewal Penalties', date: 'Updated 2024', type: 'PDF', size: '0.5 MB' },
        { title: 'Renewal Processing Guidelines', date: 'Updated 2024', type: 'PDF', size: '0.8 MB' }
    ]
});

const categories = [
    { id: 'all', name: 'All Documents', icon: '📋' },
    { id: 'business-registration', name: 'Business Registration', icon: '🏢' },
    { id: 'requirements', name: 'Requirements', icon: '📋' },
    { id: 'fees', name: 'Fees & Taxes', icon: '💰' },
    { id: 'procedures', name: 'Procedures', icon: '⚙️' },
    { id: 'renewal', name: 'Renewal', icon: '🔄' }
];

const selectCategory = (categoryId: string) => {
    selectedCategory.value = categoryId;
};


</script>

<template>
    <TopBar/>
    <MastHead/>

    <div class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="grid lg:grid-cols-4 gap-8">
                <div class="lg:col-span-3">
                    <!-- Certificate of Registration Section -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h2 class="text-3xl font-bold text-gray-900 mb-6">Certificate of Registration</h2>
                        <div class="flex justify-center mb-8">
                            <div class="relative w-80 h-80">
                                <img 
                                    src="/images/certificate-registration.jpg" 
                                    alt="Certificate of Registration" 
                                    class="w-full h-full object-cover rounded-lg"
                                />
                            </div>
                        </div>
                        
                        <!-- Certificate Description -->
                        <div class="bg-gray-50 rounded-lg p-6 mb-6">
                            <h3 class="text-xl font-bold text-black mb-4">About Certificate of Registration</h3>
                            <p class="text-gray-800 leading-relaxed mb-4">
                                The Certificate of Registration is an official document issued by the municipality to businesses 
                                and establishments operating within its jurisdiction. This certificate serves as proof that a business 
                                has been duly registered and is authorized to operate in accordance with local ordinances and regulations.
                            </p>
                            <p class="text-gray-800 leading-relaxed">
                                This certificate is essential for legal business operations and must be renewed annually. 
                                It demonstrates compliance with municipal requirements and contributes to the orderly development 
                                of our local economy.
                            </p>
                        </div>

                        <!-- Registration Benefits -->
                        <div class="grid md:grid-cols-2 gap-6 mb-8">
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h4 class="text-lg font-semibold text-black mb-3">Benefits of Registration</h4>
                                <ul class="text-gray-800 space-y-2 text-sm">
                                    <li>• Legal authorization to operate business</li>
                                    <li>• Access to municipal services and support</li>
                                    <li>• Protection under local business laws</li>
                                    <li>• Eligibility for government contracts</li>
                                    <li>• Tax incentives and benefits</li>
                                    <li>• Business development assistance</li>
                                </ul>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h4 class="text-lg font-semibold text-black mb-3">Registration Requirements</h4>
                                <ul class="text-gray-800 space-y-2 text-sm">
                                    <li>• Barangay Clearance</li>
                                    <li>• Community Tax Certificate (CEDULA)</li>
                                    <li>• Fire Safety Inspection Certificate</li>
                                    <li>• Sanitary Permit</li>
                                    <li>• Valid government-issued ID</li>
                                    <li>• Proof of business location</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Registration Process -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Registration Process</h3>
                        
                        <div class="space-y-6">
                            <!-- Step 1 -->
                            <div class="flex items-start space-x-4">
                                <div class="w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold flex-shrink-0">
                                    1
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-lg font-semibold text-gray-900 mb-2">Submit Requirements</h4>
                                    <p class="text-gray-600 text-sm">
                                        Prepare and submit all required documents including barangay clearance, CEDULA, 
                                        fire safety certificate, and sanitary permit.
                                    </p>
                                </div>
                            </div>

                            <!-- Step 2 -->
                            <div class="flex items-start space-x-4">
                                <div class="w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold flex-shrink-0">
                                    2
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-lg font-semibold text-gray-900 mb-2">Pay Registration Fees</h4>
                                    <p class="text-gray-600 text-sm">
                                        Pay the applicable registration fees and taxes based on your business type and capital.
                                    </p>
                                </div>
                            </div>

                            <!-- Step 3 -->
                            <div class="flex items-start space-x-4">
                                <div class="w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold flex-shrink-0">
                                    3
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-lg font-semibold text-gray-900 mb-2">Document Review</h4>
                                    <p class="text-gray-600 text-sm">
                                        Municipal staff will review your application and verify all submitted documents.
                                    </p>
                                </div>
                            </div>

                            <!-- Step 4 -->
                            <div class="flex items-start space-x-4">
                                <div class="w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold flex-shrink-0">
                                    4
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-lg font-semibold text-gray-900 mb-2">Receive Certificate</h4>
                                    <p class="text-gray-600 text-sm">
                                        Once approved, you will receive your Certificate of Registration and Business Permit.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Document Categories -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Registration Documents</h3>
                        
                        <!-- Category Filter -->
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

                        <!-- Documents Grid -->
                        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <div 
                                v-for="(documents, categoryId) in registrationData" 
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

                    <!-- Registration Statistics -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Registration Statistics</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                            <div class="text-center">
                                <div class="text-3xl font-bold text-blue-600 mb-2">1,250</div>
                                <div class="text-sm text-gray-600">Registered Businesses</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-green-600 mb-2">95%</div>
                                <div class="text-sm text-gray-600">Approval Rate</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-purple-600 mb-2">3-5</div>
                                <div class="text-sm text-gray-600">Processing Days</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-orange-600 mb-2">24/7</div>
                                <div class="text-sm text-gray-600">Online Access</div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Contact Information</h3>
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900 mb-3">Business Registration Office</h4>
                                <div class="space-y-2 text-sm text-gray-600">
                                    <p><strong>Email:</strong> business.registration@municipality.gov.ph</p>
                                    <p><strong>Phone:</strong> (054) 123-4568</p>
                                    <p><strong>Address:</strong> Municipal Hall, Business Registration Office</p>
                                    <p><strong>Office Hours:</strong> Monday - Friday, 8:00 AM - 5:00 PM</p>
                                </div>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900 mb-3">Online Registration</h4>
                                <p class="text-sm text-gray-600 mb-4">
                                    Apply for business registration online through our e-government portal.
                                </p>
                                <button class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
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

    <BackToTop/>
</template>

