<script setup lang="ts">
import TopBar from './sections/TopBar.vue';
import MastHead from './sections/MastHead.vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import StandardFooter from './sections/StandardFooter.vue';
import RightSideBar from './sections/RightSideBar.vue';
import { ref } from 'vue';
import BackToTop from './sections/BackToTop.vue';

// Reactive data for transparency documents
const selectedCategory = ref('all');
const transparencyData = ref({
    'financial-reports': [
        { title: 'Annual Financial Report 2024', date: 'December 2024', type: 'PDF', size: '2.5 MB' },
        { title: 'Quarterly Financial Report Q4 2024', date: 'October 2024', type: 'PDF', size: '1.8 MB' },
        { title: 'Budget Execution Report 2024', date: 'September 2024', type: 'PDF', size: '3.2 MB' },
        { title: 'Statement of Receipts and Expenditures', date: 'August 2024', type: 'PDF', size: '2.1 MB' }
    ],
    'procurement': [
        { title: 'Annual Procurement Plan 2024', date: 'January 2024', type: 'PDF', size: '1.5 MB' },
        { title: 'Bid Documents - Municipal Hall Renovation', date: 'March 2024', type: 'PDF', size: '4.2 MB' },
        { title: 'Contract Awards Report Q3 2024', date: 'September 2024', type: 'PDF', size: '2.8 MB' },
        { title: 'Supplies and Materials Procurement', date: 'November 2024', type: 'PDF', size: '1.9 MB' }
    ],
    'projects': [
        { title: 'Infrastructure Projects Status Report', date: 'December 2024', type: 'PDF', size: '3.5 MB' },
        { title: 'Road Construction Projects 2024', date: 'October 2024', type: 'PDF', size: '2.7 MB' },
        { title: 'Water System Improvement Project', date: 'August 2024', type: 'PDF', size: '4.1 MB' },
        { title: 'Public Market Rehabilitation Project', date: 'June 2024', type: 'PDF', size: '3.8 MB' }
    ],
    'ordinances': [
        { title: 'Municipal Ordinance No. 2024-001', date: 'January 2024', type: 'PDF', size: '1.2 MB' },
        { title: 'Municipal Ordinance No. 2024-002', date: 'March 2024', type: 'PDF', size: '1.4 MB' },
        { title: 'Municipal Ordinance No. 2024-003', date: 'May 2024', type: 'PDF', size: '1.6 MB' },
        { title: 'Municipal Ordinance No. 2024-004', date: 'July 2024', type: 'PDF', size: '1.3 MB' }
    ],
    'resolutions': [
        { title: 'Municipal Resolution No. 2024-001', date: 'February 2024', type: 'PDF', size: '0.8 MB' },
        { title: 'Municipal Resolution No. 2024-002', date: 'April 2024', type: 'PDF', size: '0.9 MB' },
        { title: 'Municipal Resolution No. 2024-003', date: 'June 2024', type: 'PDF', size: '1.1 MB' },
        { title: 'Municipal Resolution No. 2024-004', date: 'August 2024', type: 'PDF', size: '1.0 MB' }
    ]
});

const categories = [
    { id: 'all', name: 'All Documents', icon: '📋' },
    { id: 'financial-reports', name: 'Financial Reports', icon: '💰' },
    { id: 'procurement', name: 'Procurement', icon: '🏗️' },
    { id: 'projects', name: 'Projects', icon: '🏢' },
    { id: 'ordinances', name: 'Ordinances', icon: '⚖️' },
    { id: 'resolutions', name: 'Resolutions', icon: '📜' }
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
                    <!-- Transparency Seal Section -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h2 class="text-3xl font-bold text-gray-900 mb-6">Transparency Seal</h2>
                        <div class="flex justify-center mb-8">
                            <div class="relative w-80 h-80">
                                <img 
                                    src="/images/transparency-seal.jpg" 
                                    alt="Transparency Seal" 
                                    class="w-full h-full object-cover rounded-lg"
                                />
                                
                            </div>
                        </div>
                        <!-- Transparency Seal Description -->
                        <div class="bg-gray-50 rounded-lg p-6 mb-6">
                            <h3 class="text-xl font-bold text-black mb-4">About the Transparency Seal</h3>
                            <p class="text-gray-800 leading-relaxed mb-4">
                                The Transparency Seal is awarded to government agencies that comply with the requirements of Republic Act No. 9485, 
                                also known as the Anti-Red Tape Act of 2007. This seal symbolizes our commitment to transparency, 
                                accountability, and good governance.
                            </p>
                            <p class="text-gray-800 leading-relaxed">
                                Our municipality proudly displays this seal as a testament to our dedication to providing accessible, 
                                efficient, and transparent public service to our constituents.
                            </p>
                        </div>

                        <!-- Transparency Requirements -->
                        <div class="grid md:grid-cols-2 gap-6 mb-8">
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h4 class="text-lg font-semibold text-black mb-3">What We Provide</h4>
                                <ul class="text-gray-800 space-y-2 text-sm">
                                    <li>• Agency's Mandate, Vision, Mission</li>
                                    <li>• Annual Financial Reports</li>
                                    <li>• DBM Approved Budget and Targets</li>
                                    <li>• Major Programs and Projects</li>
                                    <li>• Performance Pledges and Accomplishments</li>
                                    <li>• Procurement Information</li>
                                </ul>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h4 class="text-lg font-semibold text-black mb-3">Our Commitment</h4>
                                <ul class="text-gray-800 space-y-2 text-sm">
                                    <li>• Timely Publication of Reports</li>
                                    <li>• Easy Access to Information</li>
                                    <li>• Regular Updates of Data</li>
                                    <li>• Public Consultation</li>
                                    <li>• Feedback Mechanisms</li>
                                    <li>• Continuous Improvement</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Document Categories -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Transparency Documents</h3>
                        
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
                                v-for="(documents, categoryId) in transparencyData" 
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

                    <!-- Transparency Statistics -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Transparency Statistics</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                            <div class="text-center">
                                <div class="text-3xl font-bold text-blue-600 mb-2">20</div>
                                <div class="text-sm text-gray-600">Documents Published</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-green-600 mb-2">100%</div>
                                <div class="text-sm text-gray-600">Compliance Rate</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-purple-600 mb-2">5</div>
                                <div class="text-sm text-gray-600">Document Categories</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-orange-600 mb-2">24/7</div>
                                <div class="text-sm text-gray-600">Accessibility</div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Contact Information</h3>
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900 mb-3">For Transparency Inquiries</h4>
                                <div class="space-y-2 text-sm text-gray-600">
                                    <p><strong>Email:</strong> transparency@municipality.gov.ph</p>
                                    <p><strong>Phone:</strong> (054) 123-4567</p>
                                    <p><strong>Address:</strong> Municipal Hall, Main Street, Municipality</p>
                                    <p><strong>Office Hours:</strong> Monday - Friday, 8:00 AM - 5:00 PM</p>
                                </div>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900 mb-3">Request Information</h4>
                                <p class="text-sm text-gray-600 mb-4">
                                    Need specific information? Submit your request through our transparency portal.
                                </p>
                                <button class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                                    Submit Request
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