<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref } from 'vue';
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
    { id: 'service_standards', name: 'Service Standards', icon: '⭐' },
    { id: 'step-by-step_guide', name: 'Step-by-Step Guide', icon: '📝' },
    { id: 'forms', name: 'Forms', icon: '📄' },
    { id: 'policies', name: 'Policies', icon: '⚖️' },
];

const categories = computed(() => {
    const map = new Map<string, { id: string; name: string; icon: string }>();
    map.set('all', { id: 'all', name: 'All Documents', icon: '📋' });

    const defaultsMap = new Map(defaultCategories.map((c) => [normalizeKey(c.id), c]));

    const canonical = subcategoryMap['citizencharter'] || [];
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

const formatMimeType = (mime: string | null) => {
    if (!mime) return 'FILE';
    // Extracts the part after the slash and capitalizes it
    const type = mime.split('/').pop() || 'FILE';
    return type.toUpperCase();
};

const selectCategory = (categoryId: string) => {
    selectedCategory.value = slugify(categoryId);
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
                    <!-- Citizens Charter Section -->
                    <div class="mb-8 rounded-lg bg-white p-8 shadow-lg">
                        <h2 class="mb-6 text-3xl font-bold text-gray-900">Citizens Charter</h2>
                        <div class="mb-8 flex justify-center">
                            <div class="relative h-80 w-80">
                                <img src="/images/citizens-charter.png" alt="Citizens Charter" class="h-full w-full rounded-lg object-cover" />
                            </div>
                        </div>
                        <!-- Charter Description -->
                        <div class="mb-6 rounded-lg bg-gray-50 p-6">
                            <h3 class="mb-4 text-xl font-bold text-black">What is the Citizens Charter?</h3>
                            <p class="mb-4 leading-relaxed text-gray-800">
                                The Citizens Charter is an official document that communicates the services offered by the municipality, the
                                step-by-step procedures for availing them, the requirements, processing times, and the responsible officials. It is
                                mandated by Republic Act No. 9485 (Anti-Red Tape Act of 2007) to promote transparency, accountability, and efficient
                                public service delivery.
                            </p>
                            <p class="leading-relaxed text-gray-800">
                                The Charter empowers citizens by informing them of their rights, the standards of service they can expect, and the
                                remedies available in case of service failures or complaints.
                            </p>
                        </div>
                        <!-- Legal Basis & Purpose -->
                        <div class="mb-8 grid gap-6 md:grid-cols-2">
                            <div class="rounded-lg bg-gray-50 p-6">
                                <h4 class="mb-3 text-lg font-semibold text-black">Legal Basis</h4>
                                <ul class="space-y-2 text-sm text-gray-800">
                                    <li>• Republic Act No. 9485 (Anti-Red Tape Act of 2007)</li>
                                    <li>• DILG Memorandum Circulars</li>
                                    <li>• Local Government Code of 1991</li>
                                </ul>
                            </div>
                            <div class="rounded-lg bg-gray-50 p-6">
                                <h4 class="mb-3 text-lg font-semibold text-black">Purpose</h4>
                                <ul class="space-y-2 text-sm text-gray-800">
                                    <li>• Promote transparency and accountability</li>
                                    <li>• Ensure efficient and timely delivery of services</li>
                                    <li>• Empower citizens to demand quality service</li>
                                    <li>• Provide remedies for service failures</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Service Standards & Client Rights -->
                    <div class="mb-8 rounded-lg bg-white p-8 shadow-lg">
                        <h3 class="mb-6 text-2xl font-bold text-gray-900">Service Standards & Client Rights</h3>
                        <div class="grid gap-6 md:grid-cols-2">
                            <div class="rounded-lg bg-gray-50 p-6">
                                <h4 class="mb-3 text-lg font-semibold text-black">Service Standards</h4>
                                <ul class="space-y-2 text-sm text-gray-800">
                                    <li>• Clear and simple procedures</li>
                                    <li>• Published requirements and fees</li>
                                    <li>• Reasonable processing times</li>
                                    <li>• Courteous and professional staff</li>
                                    <li>• Accessible service facilities</li>
                                </ul>
                            </div>
                            <div class="rounded-lg bg-gray-50 p-6">
                                <h4 class="mb-3 text-lg font-semibold text-black">Client Rights</h4>
                                <ul class="space-y-2 text-sm text-gray-800">
                                    <li>• Right to information</li>
                                    <li>• Right to prompt and efficient service</li>
                                    <li>• Right to file complaints and feedback</li>
                                    <li>• Right to fair and equal treatment</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Step-by-Step Guide -->
                    <div class="mb-8 rounded-lg bg-white p-8 shadow-lg">
                        <h3 class="mb-6 text-2xl font-bold text-gray-900">How to Avail of Services</h3>
                        <div class="space-y-6">
                            <div class="flex items-start space-x-4">
                                <div
                                    class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-blue-600 text-sm font-bold text-white"
                                >
                                    1
                                </div>
                                <div class="flex-1">
                                    <h4 class="mb-2 text-lg font-semibold text-gray-900">Secure Requirements</h4>
                                    <p class="text-sm text-gray-600">
                                        Gather all necessary documents and forms as listed in the Charter for your chosen service.
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-4">
                                <div
                                    class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-blue-600 text-sm font-bold text-white"
                                >
                                    2
                                </div>
                                <div class="flex-1">
                                    <h4 class="mb-2 text-lg font-semibold text-gray-900">Proceed to the Service Counter</h4>
                                    <p class="text-sm text-gray-600">Submit your documents to the designated service counter or online portal.</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-4">
                                <div
                                    class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-blue-600 text-sm font-bold text-white"
                                >
                                    3
                                </div>
                                <div class="flex-1">
                                    <h4 class="mb-2 text-lg font-semibold text-gray-900">Processing & Evaluation</h4>
                                    <p class="text-sm text-gray-600">
                                        Wait for the processing and evaluation of your request. Processing times are indicated in the Charter.
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-4">
                                <div
                                    class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-blue-600 text-sm font-bold text-white"
                                >
                                    4
                                </div>
                                <div class="flex-1">
                                    <h4 class="mb-2 text-lg font-semibold text-gray-900">Receive Service or Document</h4>
                                    <p class="text-sm text-gray-600">
                                        Once approved, receive your requested service or document. Provide feedback if desired.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Document Categories -->
                    <div class="mb-8 rounded-lg bg-white p-8 shadow-lg">
                        <h3 class="mb-6 text-2xl font-bold text-gray-900">Charter Documents & Forms</h3>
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
                        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                            <div v-if="(filteredDocs || []).length === 0" class="col-span-full p-8 text-center text-gray-600 dark:text-gray-400">
                                <p class="text-lg font-medium">No available documents</p>
                                <p class="mt-2 text-sm">There are currently no documents for this category. Please check back later.</p>
                            </div>

                            <div v-else v-for="doc in filteredDocs" :key="doc.id">
                                <div class="cursor-pointer rounded-lg bg-gray-50 p-4 transition-shadow hover:shadow-md">
                                    <div>
                                        <div class="flex items-start justify-between gap-4">
                                            <div class="min-w-0 flex-1">
                                                <h4 class="mb-1 text-sm leading-tight font-semibold break-words text-gray-900">{{ doc.title }}</h4>
                                            </div>
                                            <div class="flex flex-shrink-0 flex-col items-end space-y-1">
                                                <p class="rounded bg-blue-100 px-2 py-0.5 text-[10px] font-bold text-blue-800">
                                                    {{ formatMimeType(doc.file?.mime_type) }}
                                                </p>
                                                <p class="text-[10px] whitespace-nowrap text-gray-500">
                                                    {{ getFileSize(doc.file?.size || null) }}
                                                </p>
                                            </div>
                                        </div>
                                        <p class="mt-1 text-xs text-gray-500">
                                            {{ doc.subcategory ? prettify(doc.subcategory) : '' }}{{ doc.subcategory ? ' • ' : ''
                                            }}{{ formatDate(doc.published_at || doc.date) }}
                                        </p>
                                    </div>

                                    <div class="mt-3 flex items-center justify-between">
                                        <a
                                            :href="`/transparencydocs/${doc.slug}?from=${props.activeCategoryFilter || ''}`"
                                            class="inline-flex items-center space-x-2 rounded bg-gray-100 px-3 py-1 text-xs font-medium text-gray-800 hover:bg-gray-200"
                                        >
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                                                />
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                                                />
                                            </svg>
                                            <span>View</span>
                                        </a>

                                        <div class="flex items-center space-x-3">
                                            <a
                                                v-if="doc.file?.path"
                                                :href="`${props.storageUrl}${doc.file.path}`"
                                                target="_blank"
                                                class="inline-flex items-center space-x-2 rounded bg-blue-600 px-3 py-1 text-xs font-medium text-white hover:bg-blue-700"
                                            >
                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    class="h-4 w-4"
                                                    fill="none"
                                                    viewBox="0 0 24 24"
                                                    stroke="currentColor"
                                                >
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M14 3v4a1 1 0 001 1h4M21 21H3v-2a4 4 0 014-4h10a4 4 0 014 4v2z"
                                                    />
                                                </svg>
                                                <span>Open</span>
                                            </a>
                                            <span v-else class="text-xs text-gray-500">No file</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Charter Statistics -->
                    <div class="mb-8 rounded-lg bg-white p-8 shadow-lg">
                        <h3 class="mb-6 text-2xl font-bold text-gray-900">Charter Statistics</h3>
                        <div class="grid grid-cols-2 gap-6 md:grid-cols-4">
                            <div class="text-center">
                                <div class="mb-2 text-3xl font-bold text-blue-600">30+</div>
                                <div class="text-sm text-gray-600">Services Covered</div>
                            </div>
                            <div class="text-center">
                                <div class="mb-2 text-3xl font-bold text-green-600">100%</div>
                                <div class="text-sm text-gray-600">Compliance Rate</div>
                            </div>
                            <div class="text-center">
                                <div class="mb-2 text-3xl font-bold text-purple-600">1-5</div>
                                <div class="text-sm text-gray-600">Processing Days</div>
                            </div>
                            <div class="text-center">
                                <div class="mb-2 text-3xl font-bold text-orange-600">24/7</div>
                                <div class="text-sm text-gray-600">Access to Info</div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="rounded-lg bg-white p-8 shadow-lg">
                        <h3 class="mb-6 text-2xl font-bold text-gray-900">Feedback & Complaints</h3>
                        <div class="grid gap-6 md:grid-cols-2">
                            <div>
                                <h4 class="mb-3 text-lg font-semibold text-gray-900">Public Assistance & Complaints Desk</h4>
                                <div class="space-y-2 text-sm text-gray-600">
                                    <p><strong>Email:</strong> citizens.charter@municipality.gov.ph</p>
                                    <p><strong>Phone:</strong> (054) 123-4570</p>
                                    <p><strong>Address:</strong> Municipal Hall, Public Assistance Desk</p>
                                    <p><strong>Office Hours:</strong> Monday - Friday, 8:00 AM - 5:00 PM</p>
                                </div>
                            </div>
                            <div>
                                <h4 class="mb-3 text-lg font-semibold text-gray-900">Submit Feedback or Complaint</h4>
                                <p class="mb-4 text-sm text-gray-600">
                                    Help us improve our services. Submit your feedback or complaint through our online portal.
                                </p>
                                <button class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700">
                                    Submit Feedback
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
