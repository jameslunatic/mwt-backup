<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref } from 'vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import MastHead from './sections/MastHead.vue';
import RightSideBar from './sections/RightSideBar.vue';
import StandardFooter from './sections/StandardFooter.vue';
import TopBar from './sections/TopBar.vue';

interface Event {
    id: number;
    title: string;
    slug: string;
    description: string;
    excerpt: string;
    image: string;
    start_date: string;
    end_date: string;
    location: string;
}

interface News {
    title: string;
    excerpt: string;
    image: string;
    published_at: string;
    slug: string;
}

interface Download {
    title: string;
    slug: string;
    excerpt: string;
    file: string;
    icon_path: string;
}

interface Order {
    id: number;
    order_number: string;
    category: string;
    description: string;
    slug: string;
    file: string;
    published_at: string;
}

interface TransparencyDoc {
    id: number;
    title: string;
    slug: string;
    description: string;
    file: string;
    category: string;
    subcategory: string;
    published_at: string;
}

interface Props {
    events?: Event[];
    news?: News[];
    downloads?: Download[];
    orders?: {
        administrative: Order[];
        executive: Order[];
    };
    transparencydocs?: TransparencyDoc[];
}

const props = defineProps<Props>();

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
});

// Reactive data for archives
const selectedYear = ref<string | null>(null);
const selectedCategory = ref('news');
const selectedSubcategory = ref<string | null>(null);
const selectedOrderCategory = ref<'administrative' | 'executive'>('administrative');
const searchQuery = ref('');

// Categories for main filter
const categories = [
    { id: 'news', name: 'News & Reports', icon: '📰' },
    { id: 'events', name: 'Events', icon: '🎉' },
    { id: 'downloads', name: 'Downloadable Forms', icon: '⬇️' },
    { id: 'orders', name: 'Orders', icon: '📋' },
    { id: 'transparencydocs', name: 'Transparency Documents', icon: '📜' },
];

// Computed properties for extracted years from actual data
const extractYears = (data: any[]): number[] => {
    if (!data || !Array.isArray(data)) return [];

    const years = new Set<number>();
    data.forEach((item) => {
        const dateField = item.start_date || item.published_at;
        if (dateField) {
            const year = new Date(dateField).getFullYear();
            years.add(year);
        }
    });

    return Array.from(years).sort((a, b) => b - a);
};

const getAvailableYears = computed(() => {
    let currentData: any[] = [];

    // Identify which dataset is currently being viewed
    if (selectedCategory.value === 'news') currentData = props.news || [];
    else if (selectedCategory.value === 'events') currentData = props.events || [];
    else if (selectedCategory.value === 'downloads') currentData = props.downloads || [];
    else if (selectedCategory.value === 'transparencydocs') currentData = props.transparencydocs || [];
    else if (selectedCategory.value === 'orders') {
        currentData = selectedOrderCategory.value === 'administrative' ? props.orders?.administrative || [] : props.orders?.executive || [];
    }

    return extractYears(currentData);
});

const ordersSubcategories = [
    { id: 'administrative', name: 'Administrative Orders', icon: '📋' },
    { id: 'executive', name: 'Executive Orders', icon: '👨‍⚖️' },
];

// Computed: Transparency Doc Categories and Subcategories
const transparencySubcategories = computed(() => {
    const subcats = new Set<string>();

    if (Array.isArray(props.transparencydocs)) {
        (props.transparencydocs || []).forEach((doc: TransparencyDoc) => {
            if (doc.subcategory) {
                subcats.add(doc.subcategory);
            }
        });
    }

    return Array.from(subcats).sort();
});

// Computed property for filtered documents based on selected category
const filteredDocuments = computed(() => {
    let documents: any[] = [];

    // 1. Get the base documents based on the active category
    if (selectedCategory.value === 'news') {
        documents = Array.isArray(props.news) ? props.news : [];
    } else if (selectedCategory.value === 'events') {
        documents = Array.isArray(props.events) ? props.events : [];
    } else if (selectedCategory.value === 'downloads') {
        documents = Array.isArray(props.downloads) ? props.downloads : [];
    } else if (selectedCategory.value === 'orders') {
        // Handle Orders subcategories (Administrative vs Executive)
        const orderList = selectedOrderCategory.value === 'administrative' ? props.orders?.administrative || [] : props.orders?.executive || [];
        documents = orderList;
    } else if (selectedCategory.value === 'transparencydocs') {
        let docs = Array.isArray(props.transparencydocs) ? props.transparencydocs : [];

        // Apply Transparency Subcategory Filter (e.g., "Full Disclosure Policy")
        if (selectedSubcategory.value) {
            docs = docs.filter((doc) => doc.subcategory === selectedSubcategory.value);
        }
        documents = docs;
    }

    // 2. Apply Search Query Filter
    if (searchQuery.value) {
        const query = searchQuery.value.toLowerCase();
        documents = documents.filter((doc) => {
            // Check for title (most documents) or order_number/description (Orders)
            return (
                (doc.title && doc.title.toLowerCase().includes(query)) ||
                (doc.order_number && doc.order_number.toLowerCase().includes(query)) ||
                (doc.description && doc.description.toLowerCase().includes(query))
            );
        });
    }

    // 3. Apply Year Filter
    if (selectedYear.value) {
        documents = documents.filter((doc) => {
            // Use the same date logic as your extractYears and getDateDisplay helpers
            const dateField = doc.start_date || doc.published_at;
            if (!dateField) return false;

            const docYear = new Date(dateField).getFullYear().toString();
            return docYear === selectedYear.value;
        });
    }

    return documents;
});

const selectCategory = (categoryId: string) => {
    selectedCategory.value = categoryId;
    selectedSubcategory.value = null;
    selectedYear.value = null;
    selectedOrderCategory.value = 'administrative';
};

const selectYear = (year: string | null) => {
    selectedYear.value = year;
};

const selectOrderCategory = (category: 'administrative' | 'executive') => {
    selectedOrderCategory.value = category;
};

const selectSubcategory = (subcategory: string | null) => {
    selectedSubcategory.value = subcategory;
};

const getDateDisplay = (item: any): string => {
    const dateField = item.start_date || item.published_at;
    if (!dateField) return 'N/A';

    const date = new Date(dateField);
    return date.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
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
                    <!-- Archives Header -->
                    <div class="mb-8 rounded-lg bg-white p-8 shadow-lg">
                        <h2 class="mb-6 text-3xl font-bold text-gray-900">Municipal Archives</h2>
                        <div class="mb-8 flex justify-center">
                            <div class="relative h-full w-full">
                                <img src="/images/Archive.webp" alt="Municipal Archives" class="h-full w-full rounded-lg object-cover" />
                            </div>
                        </div>

                        <!-- Archives Description -->
                        <div class="mb-6 rounded-lg bg-gray-50 p-6">
                            <h3 class="mb-4 text-xl font-bold text-black">About Our Archives</h3>
                            <p class="mb-4 leading-relaxed text-gray-800">
                                The Municipal Archives serves as the official repository of all municipal documents, records, and historical
                                materials. Our archives contain valuable information about the municipality's development, governance, and community
                                activities throughout the years.
                            </p>
                            <p class="leading-relaxed text-gray-800">
                                Access to these archives promotes transparency, preserves our history, and provides researchers, students, and
                                citizens with important information about our municipality's past and present.
                            </p>
                        </div>

                        <!-- Archive Features -->
                        <div class="mb-8 grid gap-6 md:grid-cols-3">
                            <div class="rounded-lg bg-gray-50 p-6">
                                <h4 class="mb-3 text-lg font-semibold text-black">Historical Records</h4>
                                <ul class="space-y-2 text-sm text-gray-800">
                                    <li>• Municipal ordinances and resolutions</li>
                                    <li>• Annual reports and budgets</li>
                                    <li>• Development project records</li>
                                    <li>• Community event documentation</li>
                                </ul>
                            </div>
                            <div class="rounded-lg bg-gray-50 p-6">
                                <h4 class="mb-3 text-lg font-semibold text-black">Digital Access</h4>
                                <ul class="space-y-2 text-sm text-gray-800">
                                    <li>• Online document search</li>
                                    <li>• Downloadable PDF files</li>
                                    <li>• Yearly archive organization</li>
                                    <li>• Category-based filtering</li>
                                </ul>
                            </div>
                            <div class="rounded-lg bg-gray-50 p-6">
                                <h4 class="mb-3 text-lg font-semibold text-black">Research Support</h4>
                                <ul class="space-y-2 text-sm text-gray-800">
                                    <li>• Academic research assistance</li>
                                    <li>• Genealogical inquiries</li>
                                    <li>• Legal document requests</li>
                                    <li>• Historical data access</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Search and Filter -->
                    <div class="mb-8 rounded-lg bg-white p-8 shadow-lg">
                        <h3 class="mb-6 text-2xl font-bold text-gray-900">Search Archives</h3>

                        <!-- Search Bar and Year Dropdown -->
                        <div class="mb-6 flex flex-col gap-4 lg:flex-row">
                            <input
                                v-model="searchQuery"
                                type="text"
                                placeholder="Search documents by title..."
                                class="flex-1 rounded-lg border border-gray-300 px-4 py-3 text-gray-700 focus:border-transparent focus:ring-2 focus:ring-blue-500"
                            />
                            <select
                                v-model="selectedYear"
                                class="cursor-pointer rounded-lg border border-gray-300 bg-white px-4 py-3 text-gray-700 focus:border-transparent focus:ring-2 focus:ring-blue-500"
                            >
                                <option :value="null">All Years</option>
                                <option v-for="year in getAvailableYears" :key="year" :value="String(year)">
                                    {{ year }}
                                </option>
                            </select>
                        </div>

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

                        <!-- Orders Category Selection (shown when Orders tab is active) -->
                        <div v-if="selectedCategory === 'orders'" class="mb-6 flex flex-wrap gap-3 border-b pb-6">
                            <span class="w-full text-sm font-semibold text-gray-700">Filter by Order Type:</span>
                            <button
                                v-for="cat in ordersSubcategories"
                                :key="cat.id"
                                @click="selectOrderCategory(cat.id)"
                                :class="[
                                    'rounded-lg px-4 py-2 text-sm font-medium transition-colors',
                                    selectedOrderCategory === cat.id ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200',
                                ]"
                            >
                                {{ cat.icon }} {{ cat.name }}
                            </button>
                        </div>

                        <!-- Transparency Docs Category & Subcategory Selection (shown when Transparency tab is active) -->
                        <div v-if="selectedCategory === 'transparencydocs'" class="mb-6 border-b pb-6">
                            <span class="mb-3 block text-sm font-semibold text-gray-700">Filter by Subcategory:</span>
                            <div class="flex flex-wrap gap-2">
                                <button
                                    @click="selectSubcategory(null)"
                                    :class="[
                                        'rounded-lg px-3 py-2 text-sm font-medium transition-colors',
                                        selectedSubcategory === null ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200',
                                    ]"
                                >
                                    All Subcategories
                                </button>
                                <button
                                    v-for="subcat in transparencySubcategories"
                                    :key="subcat"
                                    @click="selectSubcategory(subcat)"
                                    :class="[
                                        'rounded-lg px-3 py-2 text-sm font-medium transition-colors',
                                        selectedSubcategory === subcat ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200',
                                    ]"
                                >
                                    {{ subcat }}
                                </button>
                            </div>
                        </div>

                        <!-- Documents Grid -->
                        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                            <div
                                v-for="(document, index) in filteredDocuments"
                                :key="index"
                                class="cursor-pointer rounded-lg bg-gray-50 p-4 transition-shadow hover:shadow-md"
                            >
                                <div class="mb-3 flex items-start justify-between">
                                    <div class="flex-1">
                                        <h4 class="mb-1 text-sm font-semibold text-gray-900">{{ document.title }}</h4>
                                        <p class="text-xs text-gray-500">{{ getDateDisplay(document) }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between">
                                    <button class="text-xs font-medium text-blue-600 hover:text-blue-800">View Document</button>
                                    <button class="text-xs font-medium text-green-600 hover:text-green-800">Download</button>
                                </div>
                            </div>
                        </div>

                        <!-- No Results Message -->
                        <div v-if="filteredDocuments.length === 0" class="py-8 text-center">
                            <p class="text-gray-500">No documents found for the selected criteria.</p>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="rounded-lg bg-white p-8 shadow-lg">
                        <h3 class="mb-6 text-2xl font-bold text-gray-900">Archive Services</h3>
                        <div class="grid gap-6 md:grid-cols-2">
                            <div>
                                <h4 class="mb-3 text-lg font-semibold text-gray-900">Municipal Archives Office</h4>
                                <div class="space-y-2 text-sm text-gray-600">
                                    <p><strong>Email:</strong> archives@municipality.gov.ph</p>
                                    <p><strong>Phone:</strong> (054) 123-4575</p>
                                    <p><strong>Address:</strong> Municipal Hall, Archives Section</p>
                                    <p><strong>Office Hours:</strong> Monday - Friday, 8:00 AM - 5:00 PM</p>
                                </div>
                            </div>
                            <div>
                                <h4 class="mb-3 text-lg font-semibold text-gray-900">Request Archive Access</h4>
                                <p class="mb-4 text-sm text-gray-600">
                                    Need specific documents or research assistance? Contact our archives office for personalized support.
                                </p>
                                <button class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700">
                                    Request Access
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Sidebar -->
                <div class="lg:col-span-1">
                    <div class="space-y-6">
                        <!-- Four Content Boxes Section -->
                        <RightSideBar />
                    </div>
                </div>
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

<style scope>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}
</style>
