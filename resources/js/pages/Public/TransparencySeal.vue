<script setup lang="ts">
import { ref } from 'vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import BackToTop from './sections/BackToTop.vue';
import MastHead from './sections/MastHead.vue';
import RightSideBar from './sections/RightSideBar.vue';
import StandardFooter from './sections/StandardFooter.vue';
import TopBar from './sections/TopBar.vue';

// Reactive data for transparency documents
const selectedCategory = ref('all');
const transparencyData = ref({
    'financial-reports': [
        { title: 'Annual Financial Report 2024', date: 'December 2024', type: 'PDF', size: '2.5 MB' },
        { title: 'Quarterly Financial Report Q4 2024', date: 'October 2024', type: 'PDF', size: '1.8 MB' },
        { title: 'Budget Execution Report 2024', date: 'September 2024', type: 'PDF', size: '3.2 MB' },
        { title: 'Statement of Receipts and Expenditures', date: 'August 2024', type: 'PDF', size: '2.1 MB' },
    ],
    procurement: [
        { title: 'Annual Procurement Plan 2024', date: 'January 2024', type: 'PDF', size: '1.5 MB' },
        { title: 'Bid Documents - Municipal Hall Renovation', date: 'March 2024', type: 'PDF', size: '4.2 MB' },
        { title: 'Contract Awards Report Q3 2024', date: 'September 2024', type: 'PDF', size: '2.8 MB' },
        { title: 'Supplies and Materials Procurement', date: 'November 2024', type: 'PDF', size: '1.9 MB' },
    ],
    projects: [
        { title: 'Infrastructure Projects Status Report', date: 'December 2024', type: 'PDF', size: '3.5 MB' },
        { title: 'Road Construction Projects 2024', date: 'October 2024', type: 'PDF', size: '2.7 MB' },
        { title: 'Water System Improvement Project', date: 'August 2024', type: 'PDF', size: '4.1 MB' },
        { title: 'Public Market Rehabilitation Project', date: 'June 2024', type: 'PDF', size: '3.8 MB' },
    ],
    ordinances: [
        { title: 'Municipal Ordinance No. 2024-001', date: 'January 2024', type: 'PDF', size: '1.2 MB' },
        { title: 'Municipal Ordinance No. 2024-002', date: 'March 2024', type: 'PDF', size: '1.4 MB' },
        { title: 'Municipal Ordinance No. 2024-003', date: 'May 2024', type: 'PDF', size: '1.6 MB' },
        { title: 'Municipal Ordinance No. 2024-004', date: 'July 2024', type: 'PDF', size: '1.3 MB' },
    ],
    resolutions: [
        { title: 'Municipal Resolution No. 2024-001', date: 'February 2024', type: 'PDF', size: '0.8 MB' },
        { title: 'Municipal Resolution No. 2024-002', date: 'April 2024', type: 'PDF', size: '0.9 MB' },
        { title: 'Municipal Resolution No. 2024-003', date: 'June 2024', type: 'PDF', size: '1.1 MB' },
        { title: 'Municipal Resolution No. 2024-004', date: 'August 2024', type: 'PDF', size: '1.0 MB' },
    ],
});

const categories = [
    { id: 'all', name: 'All Documents', icon: '📋' },
    { id: 'financial-reports', name: 'Financial Reports', icon: '💰' },
    { id: 'procurement', name: 'Procurement', icon: '🏗️' },
    { id: 'projects', name: 'Projects', icon: '🏢' },
    { id: 'ordinances', name: 'Ordinances', icon: '⚖️' },
    { id: 'resolutions', name: 'Resolutions', icon: '📜' },
];

const selectCategory = (categoryId: string) => {
    selectedCategory.value = categoryId;
};
</script>

<template>
    <TopBar />
    <MastHead />

    <div class="bg-gray-50 py-16">
        <div class="container mx-auto px-4">
            <div class="grid gap-8 lg:grid-cols-4">
                <div class="lg:col-span-3">
                    <!-- Transparency Seal Section -->
                    <div class="mb-8 rounded-lg bg-white p-8 shadow-lg">
                        <h2 class="mb-6 text-3xl font-bold text-gray-900">Transparency Seal</h2>
                        <div class="mb-8 flex justify-center">
                            <div class="relative h-80 w-80">
                                <img src="/images/transparency-seal.png" alt="Transparency Seal" class="h-full w-full rounded-lg object-cover" />
                            </div>
                        </div>
                        <!-- Transparency Seal Description -->
                        <div class="mb-6 rounded-lg bg-gray-50 p-6">
                            <h3 class="mb-4 text-xl font-bold text-black">About the Transparency Seal</h3>
                            <p class="mb-4 leading-relaxed text-gray-800">
                                The Transparency Seal is awarded to government agencies that comply with the requirements of Republic Act No. 9485,
                                also known as the Anti-Red Tape Act of 2007. This seal symbolizes our commitment to transparency, accountability, and
                                good governance.
                            </p>
                            <p class="leading-relaxed text-gray-800">
                                Our municipality proudly displays this seal as a testament to our dedication to providing accessible, efficient, and
                                transparent public service to our constituents.
                            </p>
                        </div>

                        <!-- Transparency Requirements -->
                        <div class="mb-8 grid gap-6 md:grid-cols-2">
                            <div class="rounded-lg bg-gray-50 p-6">
                                <h4 class="mb-3 text-lg font-semibold text-black">What We Provide</h4>
                                <ul class="space-y-2 text-sm text-gray-800">
                                    <li>• Agency's Mandate, Vision, Mission</li>
                                    <li>• Annual Financial Reports</li>
                                    <li>• DBM Approved Budget and Targets</li>
                                    <li>• Major Programs and Projects</li>
                                    <li>• Performance Pledges and Accomplishments</li>
                                    <li>• Procurement Information</li>
                                </ul>
                            </div>
                            <div class="rounded-lg bg-gray-50 p-6">
                                <h4 class="mb-3 text-lg font-semibold text-black">Our Commitment</h4>
                                <ul class="space-y-2 text-sm text-gray-800">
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
                    <div class="mb-8 rounded-lg bg-white p-8 shadow-lg">
                        <h3 class="mb-6 text-2xl font-bold text-gray-900">Transparency Documents</h3>

                        <!-- Category Filter -->
                        <div class="mb-6 flex flex-wrap gap-3">
                            <button
                                v-for="category in categories"
                                :key="category.id"
                                @click="selectCategory(category.id)"
                                :class="[
                                    'rounded-lg px-4 py-2 text-sm font-medium transition-colors',
                                    selectedCategory === category.id ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200',
                                ]"
                            >
                                {{ category.icon }} {{ category.name }}
                            </button>
                        </div>

                        <!-- Documents Grid -->
                        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                            <div
                                v-for="(documents, categoryId) in transparencyData"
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
                                            <span class="rounded bg-blue-100 px-2 py-1 text-xs text-blue-800">{{ document.type }}</span>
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

                    <!-- Transparency Statistics -->
                    <div class="mb-8 rounded-lg bg-white p-8 shadow-lg">
                        <h3 class="mb-6 text-2xl font-bold text-gray-900">Transparency Statistics</h3>
                        <div class="grid grid-cols-2 gap-6 md:grid-cols-4">
                            <div class="text-center">
                                <div class="mb-2 text-3xl font-bold text-blue-600">20</div>
                                <div class="text-sm text-gray-600">Documents Published</div>
                            </div>
                            <div class="text-center">
                                <div class="mb-2 text-3xl font-bold text-green-600">100%</div>
                                <div class="text-sm text-gray-600">Compliance Rate</div>
                            </div>
                            <div class="text-center">
                                <div class="mb-2 text-3xl font-bold text-purple-600">5</div>
                                <div class="text-sm text-gray-600">Document Categories</div>
                            </div>
                            <div class="text-center">
                                <div class="mb-2 text-3xl font-bold text-orange-600">24/7</div>
                                <div class="text-sm text-gray-600">Accessibility</div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="rounded-lg bg-white p-8 shadow-lg">
                        <h3 class="mb-6 text-2xl font-bold text-gray-900">Contact Information</h3>
                        <div class="grid gap-6 md:grid-cols-2">
                            <div>
                                <h4 class="mb-3 text-lg font-semibold text-gray-900">For Transparency Inquiries</h4>
                                <div class="space-y-2 text-sm text-gray-600">
                                    <p><strong>Email:</strong> transparency@municipality.gov.ph</p>
                                    <p><strong>Phone:</strong> (054) 123-4567</p>
                                    <p><strong>Address:</strong> Municipal Hall, Main Street, Municipality</p>
                                    <p><strong>Office Hours:</strong> Monday - Friday, 8:00 AM - 5:00 PM</p>
                                </div>
                            </div>
                            <div>
                                <h4 class="mb-3 text-lg font-semibold text-gray-900">Request Information</h4>
                                <p class="mb-4 text-sm text-gray-600">
                                    Need specific information? Submit your request through our transparency portal.
                                </p>
                                <button class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700">
                                    Submit Request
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
    <BackToTop />
</template>
