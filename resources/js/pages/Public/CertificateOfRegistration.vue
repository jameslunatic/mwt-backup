<script setup lang="ts">
import { computed, ref } from 'vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import BackToTop from './sections/BackToTop.vue';
import MastHead from './sections/MastHead.vue';
import RightSideBar from './sections/RightSideBar.vue';
import StandardFooter from './sections/StandardFooter.vue';
import TopBar from './sections/TopBar.vue';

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

const slugify = (val: string | null | undefined) =>
    val
        ? String(val)
              .toLowerCase()
              .replace(/[^a-z0-9]+/g, '-')
              .replace(/(^-|-$)/g, '')
        : '';
const normalizeKey = (val: string | null | undefined) =>
    val
        ? String(val)
              .toLowerCase()
              .replace(/[^a-z0-9]/g, '')
              .replace(/s$/, '')
        : '';

const selectedCategory = ref(slugify(props.activeSubcategoryFilter) || 'all');

const prettify = (val: string | null) => (val ? val.replace(/[-_]/g, ' ').replace(/\b\w/g, (c) => c.toUpperCase()) : '');

import { subcategoryMap } from '@/helpers/transparencySubcategories';

const defaultCategories = [
    { id: 'business_registration', name: 'Business Registration', icon: '🏢' },
    { id: 'requirements', name: 'Requirements', icon: '📋' },
    { id: 'fees_taxes', name: 'Fees & Taxes', icon: '💰' },
    { id: 'procedures', name: 'Procedures', icon: '⚙️' },
    { id: 'renewal', name: 'Renewal', icon: '🔄' },
];

const categories = computed(() => {
    const map = new Map<string, { id: string; name: string; icon: string }>();
    map.set('all', { id: 'all', name: 'All Documents', icon: '📋' });

    const defaultsMap = new Map(defaultCategories.map((c) => [normalizeKey(c.id), c]));

    const canonical = subcategoryMap['registration'] || [];
    canonical.forEach((s) => {
        const key = normalizeKey(s.value);
        const def = defaultsMap.get(key);
        map.set(key, { id: slugify(s.value), name: s.label, icon: def?.icon || '' });
    });

    if (props.subcategoryOptions && props.subcategoryOptions.length) {
        (props.subcategoryOptions as any).forEach((s: any) => {
            const key = normalizeKey(s.value || s.label);
            if (!map.has(key)) {
                const def = defaultsMap.get(key);
                map.set(key, { id: slugify(s.value), name: s.label, icon: def?.icon || '' });
            }
        });
    }

    return Array.from(map.values());
});

const filteredDocs = computed(() => {
    const list = props.transparencydocs?.data || [];
    if (selectedCategory.value === 'all') return list;
    const selectedKey = normalizeKey(selectedCategory.value);
    return list.filter((d: any) => normalizeKey(d.subcategory) === selectedKey);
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
    selectedCategory.value = slugify(categoryId);
};
</script>

<template>
    <TopBar />
    <MastHead />

    <div class="bg-gray-50 py-16">
        <div class="container mx-auto px-4">
            <div class="grid gap-8 lg:grid-cols-4">
                <div class="lg:col-span-3">
                    <!-- Certificate of Registration Section -->
                    <div class="mb-8 rounded-lg bg-white p-8 shadow-lg">
                        <h2 class="mb-6 text-3xl font-bold text-gray-900">Certificate of Registration</h2>
                        <div class="mb-8 flex justify-center">
                            <div class="relative h-80">
                                <img
                                    src="/images/certificate-registration.png"
                                    alt="Certificate of Registration"
                                    class="h-full w-full rounded-lg object-cover"
                                />
                            </div>
                        </div>

                        <!-- Certificate Description -->
                        <div class="mb-6 rounded-lg bg-gray-50 p-6">
                            <h3 class="mb-4 text-xl font-bold text-black">About Certificate of Registration</h3>
                            <p class="mb-4 leading-relaxed text-gray-800">
                                The Certificate of Registration is an official document issued by the municipality to businesses and establishments
                                operating within its jurisdiction. This certificate serves as proof that a business has been duly registered and is
                                authorized to operate in accordance with local ordinances and regulations.
                            </p>
                            <p class="leading-relaxed text-gray-800">
                                This certificate is essential for legal business operations and must be renewed annually. It demonstrates compliance
                                with municipal requirements and contributes to the orderly development of our local economy.
                            </p>
                        </div>

                        <!-- Registration Benefits -->
                        <div class="mb-8 grid gap-6 md:grid-cols-2">
                            <div class="rounded-lg bg-gray-50 p-6">
                                <h4 class="mb-3 text-lg font-semibold text-black">Benefits of Registration</h4>
                                <ul class="space-y-2 text-sm text-gray-800">
                                    <li>• Legal authorization to operate business</li>
                                    <li>• Access to municipal services and support</li>
                                    <li>• Protection under local business laws</li>
                                    <li>• Eligibility for government contracts</li>
                                    <li>• Tax incentives and benefits</li>
                                    <li>• Business development assistance</li>
                                </ul>
                            </div>
                            <div class="rounded-lg bg-gray-50 p-6">
                                <h4 class="mb-3 text-lg font-semibold text-black">Registration Requirements</h4>
                                <ul class="space-y-2 text-sm text-gray-800">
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
                    <div class="mb-8 rounded-lg bg-white p-8 shadow-lg">
                        <h3 class="mb-6 text-2xl font-bold text-gray-900">Registration Process</h3>

                        <div class="space-y-6">
                            <!-- Step 1 -->
                            <div class="flex items-start space-x-4">
                                <div
                                    class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-blue-600 text-sm font-bold text-white"
                                >
                                    1
                                </div>
                                <div class="flex-1">
                                    <h4 class="mb-2 text-lg font-semibold text-gray-900">Submit Requirements</h4>
                                    <p class="text-sm text-gray-600">
                                        Prepare and submit all required documents including barangay clearance, CEDULA, fire safety certificate, and
                                        sanitary permit.
                                    </p>
                                </div>
                            </div>

                            <!-- Step 2 -->
                            <div class="flex items-start space-x-4">
                                <div
                                    class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-blue-600 text-sm font-bold text-white"
                                >
                                    2
                                </div>
                                <div class="flex-1">
                                    <h4 class="mb-2 text-lg font-semibold text-gray-900">Pay Registration Fees</h4>
                                    <p class="text-sm text-gray-600">
                                        Pay the applicable registration fees and taxes based on your business type and capital.
                                    </p>
                                </div>
                            </div>

                            <!-- Step 3 -->
                            <div class="flex items-start space-x-4">
                                <div
                                    class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-blue-600 text-sm font-bold text-white"
                                >
                                    3
                                </div>
                                <div class="flex-1">
                                    <h4 class="mb-2 text-lg font-semibold text-gray-900">Document Review</h4>
                                    <p class="text-sm text-gray-600">
                                        Municipal staff will review your application and verify all submitted documents.
                                    </p>
                                </div>
                            </div>

                            <!-- Step 4 -->
                            <div class="flex items-start space-x-4">
                                <div
                                    class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-blue-600 text-sm font-bold text-white"
                                >
                                    4
                                </div>
                                <div class="flex-1">
                                    <h4 class="mb-2 text-lg font-semibold text-gray-900">Receive Certificate</h4>
                                    <p class="text-sm text-gray-600">
                                        Once approved, you will receive your Certificate of Registration and Business Permit.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Document Categories -->
                    <div class="mb-8 rounded-lg bg-white p-8 shadow-lg">
                        <h3 class="mb-6 text-2xl font-bold text-gray-900">Registration Documents</h3>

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
                            <div v-if="(filteredDocs || []).length === 0" class="col-span-full p-8 text-center text-gray-600 dark:text-gray-400">
                                <p class="text-lg font-medium">No available documents</p>
                                <p class="mt-2 text-sm">There are currently no documents for this category. Please check back later.</p>
                            </div>

                            <div v-else v-for="doc in filteredDocs" :key="doc.id">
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

                    <!-- Registration Statistics -->
                    <div class="mb-8 rounded-lg bg-white p-8 shadow-lg">
                        <h3 class="mb-6 text-2xl font-bold text-gray-900">Registration Statistics</h3>
                        <div class="grid grid-cols-2 gap-6 md:grid-cols-4">
                            <div class="text-center">
                                <div class="mb-2 text-3xl font-bold text-blue-600">1,250</div>
                                <div class="text-sm text-gray-600">Registered Businesses</div>
                            </div>
                            <div class="text-center">
                                <div class="mb-2 text-3xl font-bold text-green-600">95%</div>
                                <div class="text-sm text-gray-600">Approval Rate</div>
                            </div>
                            <div class="text-center">
                                <div class="mb-2 text-3xl font-bold text-purple-600">3-5</div>
                                <div class="text-sm text-gray-600">Processing Days</div>
                            </div>
                            <div class="text-center">
                                <div class="mb-2 text-3xl font-bold text-orange-600">24/7</div>
                                <div class="text-sm text-gray-600">Online Access</div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="rounded-lg bg-white p-8 shadow-lg">
                        <h3 class="mb-6 text-2xl font-bold text-gray-900">Contact Information</h3>
                        <div class="grid gap-6 md:grid-cols-2">
                            <div>
                                <h4 class="mb-3 text-lg font-semibold text-gray-900">Business Registration Office</h4>
                                <div class="space-y-2 text-sm text-gray-600">
                                    <p><strong>Email:</strong> business.registration@municipality.gov.ph</p>
                                    <p><strong>Phone:</strong> (054) 123-4568</p>
                                    <p><strong>Address:</strong> Municipal Hall, Business Registration Office</p>
                                    <p><strong>Office Hours:</strong> Monday - Friday, 8:00 AM - 5:00 PM</p>
                                </div>
                            </div>
                            <div>
                                <h4 class="mb-3 text-lg font-semibold text-gray-900">Online Registration</h4>
                                <p class="mb-4 text-sm text-gray-600">Apply for business registration online through our e-government portal.</p>
                                <button class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700">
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

    <BackToTop />
</template>
