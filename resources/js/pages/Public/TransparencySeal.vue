<script setup lang="ts">
import { computed, ref } from 'vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import BackToTop from './sections/BackToTop.vue';
import MastHead from './sections/MastHead.vue';
import RightSideBar from './sections/RightSideBar.vue';
import StandardFooter from './sections/StandardFooter.vue';
import TopBar from './sections/TopBar.vue';

// Dynamic props passed from Inertia
const props = defineProps({
    transparencydocs: Object,
    publishedYears: Array,
    activeCategoryFilter: [String, null],
    activeSubcategoryFilter: [String, null],
    activeYear: [String, Number, null],
    categoryOptions: Array,
    subcategoryOptions: Array,
    metaTitle: String,
    metaDescription: String,
    storageUrl: String,
});

const selectedCategory = ref(props.activeSubcategoryFilter || 'all');

const prettify = (val: string | null) => (val ? val.replace(/[-_]/g, ' ').replace(/\b\w/g, (c) => c.toUpperCase()) : '');

const categories = computed(() => {
    const base = [{ id: 'all', name: 'All Documents', icon: '📋' }];
    if (props.subcategoryOptions && props.subcategoryOptions.length) {
        return base.concat((props.subcategoryOptions as any).map((s: any) => ({ id: s.value, name: s.label, icon: '' })));
    }
    // Derive from docs if no explicit options
    const existing: string[] = [];
    (props.transparencydocs?.data || []).forEach((d: any) => {
        if (d.subcategory && !existing.includes(d.subcategory)) existing.push(d.subcategory);
    });
    return base.concat(existing.map((s) => ({ id: s, name: prettify(s), icon: '' })));
});

const filteredDocs = computed(() => {
    const list = props.transparencydocs?.data || [];
    if (selectedCategory.value === 'all') return list;
    return list.filter((d: any) => d.subcategory === selectedCategory.value);
});

const formatDate = (dateString: string | null) => {
    if (!dateString) return 'N/A';
    try {
        return new Date(dateString).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
        });
    } catch (e) {
        return 'Invalid Date';
    }
};

const getFileSize = (bytes: number | null) => {
    if (!bytes) return '';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
};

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
                            <div v-for="doc in filteredDocs" :key="doc.id">
                                <div class="cursor-pointer rounded-lg bg-gray-50 p-4 transition-shadow hover:shadow-md">
                                    <div class="mb-3">
                                        <h4 class="mb-1 text-sm font-semibold text-gray-900">{{ doc.title }}</h4>
                                        <p class="text-xs text-gray-500">
                                            {{ doc.subcategory ? prettify(doc.subcategory) : '' }}{{ doc.subcategory ? ' • ' : ''
                                            }}{{ formatDate(doc.published_at || doc.date) }}
                                        </p>
                                    </div>

                                    <div class="mb-3">
                                        <div v-if="doc.file && doc.file.path">
                                            <a
                                                :href="`${props.storageUrl}${doc.file.path}`"
                                                target="_blank"
                                                class="text-sm text-blue-600 hover:underline"
                                                >{{ doc.file.original_name || 'Download' }}</a
                                            >
                                            <span class="ml-2 text-xs text-gray-500">{{ getFileSize(doc.file.size) }}</span>
                                        </div>
                                        <div v-else class="text-sm text-gray-500">No file attached</div>
                                    </div>

                                    <p class="mt-2 text-sm text-gray-700">{{ doc.description }}</p>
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
