<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { computed, onMounted, onUnmounted, ref } from 'vue';
import MunicipalityMap from './MunicipalityMap.vue';

interface Props {
    events?: any[];
}

const props = withDefaults(defineProps<Props>(), {
    events: () => [],
});

const page = usePage();
const siteSettings = page.props.siteSettings || {};

const selectedArchiveMonth = ref('');

interface NewsItem {
    title: string;
    excerpt: string;
    image: string;
    published_at: string;
    slug: string;
}
const news = ref<NewsItem[]>([]);

interface EventItem {
    id: number;
    title: string;
    slug: string;
    image: string;
    description: string;
    excerpt: string;
    start_date: string;
    end_date: string;
    location: string;
}
interface GroupedEvents {
    monthYear: string;
    events: EventItem[];
}
const groupedEvents = ref<GroupedEvents[]>([]);
const eventsLoading = ref(true); // Set to true to show a loading state initially

//const events = ref(props.events || []);
const loading = ref(true);
//const eventsLoading = ref(false); // Set to false since we're getting events from props

// Calendar state
const today = new Date();
const calendarMonth = ref(today.getMonth()); // 0-indexed
const calendarYear = ref(today.getFullYear());

const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

const calendarHeader = computed(() => {
    if (selectedDate.value) {
        const day = selectedDate.value.getDate();
        return `${monthNames[calendarMonth.value]} ${day}, ${calendarYear.value}`;
    }
    return `${monthNames[calendarMonth.value]} ${calendarYear.value}`;
});

function prevMonth() {
    if (calendarMonth.value === 0) {
        calendarMonth.value = 11;
        calendarYear.value--;
    } else {
        calendarMonth.value--;
    }
}
function nextMonth() {
    if (calendarMonth.value === 11) {
        calendarMonth.value = 0;
        calendarYear.value++;
    } else {
        calendarMonth.value++;
    }
}

// Dynamic content from site settings
const contentTitle = computed(() => siteSettings.content_area_title || 'Latest News & Updates');
const contentSubtitle = computed(
    () => siteSettings.content_area_subtitle || 'Stay informed with the latest news and announcements from our municipality.',
);

const fetchNews = async () => {
    try {
        const response = await fetch(`/api/news?t=${Date.now()}`);
        const data: NewsItem[] = await response.json();
        news.value = data;
    } catch (error) {
        console.error('Error fetching news:', error);
        news.value = [
            {
                title: 'Municipal Development Projects',
                excerpt:
                    'New infrastructure projects are underway to improve our community facilities. These developments will enhance the quality of life for all residents.',
                image: '/images/construction.jpg',
                published_at: '2024-07-30T00:00:00.000000Z',
                slug: 'municipal-development-projects',
            },
            {
                title: 'Health Services Enhancement',
                excerpt:
                    'Enhanced medical services and facilities are now available at our municipal health center. New equipment and trained staff to serve our community better.',
                image: '/images/medical.jpg',
                published_at: '2024-07-28T00:00:00.000000Z',
                slug: 'health-services-enhancement',
            },
            {
                title: 'Educational Programs',
                excerpt:
                    'New scholarship programs and educational initiatives for our youth. Investing in the future of our community through quality education.',
                image: '/images/scholarship1.jpg',
                published_at: '2024-07-25T00:00:00.000000Z',
                slug: 'educational-programs',
            },
        ];
    } finally {
        loading.value = false;
    }
};

const fetchEvents = async () => {
    // Only fetch if no events are provided via props
    eventsLoading.value = true;
    try {
        // const response = await fetch(`/api/events?t=${Date.now()}`);
        // const data = await response.json();
        // events.value = data;
        const response = await fetch('/api/events');
        if (response.ok) {
            groupedEvents.value = await response.json();
        } else {
            console.error('Failed to fetch events: ', response.statusText);
        }
    } catch (error) {
        console.error('Failed to fetch events: ', error);
    } finally {
        eventsLoading.value = false;
    }
};

const formatDate = (dateString: string) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};

const formatEventDate = (dateString: string) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        weekday: 'short',
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const showCalendarPopup = ref(false);

const openCalendarPopup = () => {
    showCalendarPopup.value = true;
};

const closeCalendarPopup = () => {
    showCalendarPopup.value = false;
};

// Helper to get number of days in a month
const daysInMonth = (month: number, year: number) => {
    return new Date(year, month + 1, 0).getDate();
};

// Helper to get the day of week the month starts on (0=Sun, 1=Mon, ...)
const startDayOfMonth = (month: number, year: number) => {
    return new Date(year, month, 1).getDay();
};

const selectedDate = ref<Date | null>(new Date());

const selectDate = (day: number) => {
    calendarMonth.value = calendarMonth.value;
    calendarYear.value = calendarYear.value;
    selectedDate.value = new Date(calendarYear.value, calendarMonth.value, day);
    closeCalendarPopup();
};

// const eventsNearSelectedDate = computed(() => {
//     if (!selectedDate.value) {
//         return events.value;
//     }
//     const selectedMonth = selectedDate.value.getMonth();
//     const selectedYear = selectedDate.value.getFullYear();
//     // Filter events where event date is in the same month and year as selected date
//     return events.value.filter((event) => {
//         const eventDate = new Date(event.start_date);
//         return eventDate.getMonth() === selectedMonth && eventDate.getFullYear() === selectedYear;
//     });
// });

const navigateToArchive = () => {
    if (selectedArchiveMonth.value) {
        // Navigate to the selected archive month
        window.location.href = `/archives/${selectedArchiveMonth.value}`;
    }
};

// Animation state management
const isVisible = ref(false);
const headerVisible = ref(false);
const administrativeVisible = ref(false);
const rightsidebarVisible = ref(false);
const missionVisible = ref(false);
const newsVisible = ref(false); //
const administrativeOrdersVisible = ref(false);
const executiveOrdersVisible = ref(false);
const onlineServicesVisible = ref(false);
const archiveVisible = ref(false);
const formsVisible = ref(false);
const hoursVisible = ref(false);
const calendarVisible = ref(false);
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
    fetchNews();
    fetchEvents();
    window.addEventListener('scroll', handleScroll);

    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px',
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                const target = entry.target as HTMLElement;
                if (target.classList.contains('header-section')) headerVisible.value = true;
                if (target.classList.contains('administrative-section')) administrativeVisible.value = true;
                if (target.classList.contains('mission-section')) missionVisible.value = true;
                if (target.classList.contains('rightsidebar-section')) rightsidebarVisible.value = true;
                if (target.classList.contains('news-section')) newsVisible.value = true;
                if (target.classList.contains('administrativeOrders-section')) administrativeOrdersVisible.value = true;
                if (target.classList.contains('executiveOrders-section')) executiveOrdersVisible.value = true;
                if (target.classList.contains('onlineServices-section')) onlineServicesVisible.value = true;
                if (target.classList.contains('archive-section')) archiveVisible.value = true;
                if (target.classList.contains('forms-section')) formsVisible.value = true;
                if (target.classList.contains('hours-section')) hoursVisible.value = true;
                if (target.classList.contains('calendar-section')) calendarVisible.value = true;

                observer.unobserve(target);
            }
        });
    }, observerOptions);

    // Observe sections after component mounts
    setTimeout(() => {
        const sections = document.querySelectorAll('.animate-section');
        sections.forEach((section) => observer.observe(section));
        isVisible.value = true;
    }, 100);
});

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll);
});
</script>

<template>
    <div class="ContentArea">
        <!-- 4. Content Area - Two Column Layout -->
        <div class="bg-gray-50 py-16">
            <!-- Content Area  -->
            <div class="bg-gray-50 py-16">
                <div class="container mx-auto px-4">
                    <div class="grid gap-8 lg:grid-cols-4">
                        <!-- Main Content Area -->
                        <div class="lg:col-span-3">
                            <div class="header-section animate-section rounded-lg bg-white p-8 shadow-lg">
                                <h2
                                    class="mb-6 text-3xl font-bold text-gray-900"
                                    :class="[
                                        'transform transition-all duration-800',
                                        headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                    ]"
                                >
                                    Welcome to Municipality of Camarines Sur
                                </h2>

                                <div class="prose about-section animate-section max-w-none">
                                    <p
                                        class="mb-6 leading-relaxed text-gray-600"
                                        :class="[
                                            'transform transition-all delay-200 duration-800',
                                            headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                        ]"
                                    >
                                        Welcome to the official website of the Municipality of Camarines Sur. We are committed to providing efficient
                                        and transparent public service to our constituents. Our municipality is dedicated to fostering sustainable
                                        development, preserving our rich cultural heritage, and improving the quality of life for all our residents.
                                    </p>

                                    <!-- Enhanced Mission and Vision -->
                                    <div class="mission-section animate-section">
                                        <div class="grid gap-8 md:grid-cols-2">
                                            <!-- Mission Card -->
                                            <div
                                                :class="[
                                                    'group relative transform overflow-hidden rounded-2xl transition-all delay-300 duration-800 hover:scale-105',
                                                    missionVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                                ]"
                                            >
                                                <div class="absolute inset-0 bg-gradient-to-br from-blue-500 to-blue-700 opacity-90"></div>
                                                <div
                                                    class="absolute inset-0 bg-black opacity-0 transition-opacity duration-300 group-hover:opacity-10"
                                                ></div>

                                                <!-- Glassmorphism overlay -->
                                                <div class="relative h-full rounded-2xl border border-white/20 bg-white/10 p-8 backdrop-blur-sm">
                                                    <div class="mb-6 flex items-center">
                                                        <div class="mr-4 flex h-12 w-12 items-center justify-center rounded-full bg-white/20">
                                                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path
                                                                    stroke-linecap="round"
                                                                    stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M13 10V3L4 14h7v7l9-11h-7z"
                                                                ></path>
                                                            </svg>
                                                        </div>
                                                        <h3 class="text-2xl font-bold text-white">Our Mission</h3>
                                                    </div>

                                                    <p class="text-lg leading-relaxed text-blue-50">
                                                        To provide excellent public service and promote sustainable development for a progressive and
                                                        resilient community, ensuring the welfare and prosperity of all our constituents.
                                                    </p>

                                                    <!-- Decorative elements -->
                                                    <div
                                                        class="absolute top-4 right-4 h-20 w-20 rounded-full border border-white/20 opacity-50"
                                                    ></div>
                                                    <div
                                                        class="absolute bottom-4 left-4 h-16 w-16 rounded-full border border-white/20 opacity-30"
                                                    ></div>
                                                </div>
                                            </div>

                                            <!-- Vision Card -->
                                            <div
                                                :class="[
                                                    'group relative transform overflow-hidden rounded-2xl transition-all delay-500 duration-800 hover:scale-105',
                                                    missionVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                                ]"
                                            >
                                                <div class="absolute inset-0 bg-gradient-to-br from-green-500 to-emerald-700 opacity-90"></div>

                                                <!-- Glassmorphism overlay -->
                                                <div class="relative h-full rounded-2xl border border-white/20 bg-white/10 p-8 backdrop-blur-sm">
                                                    <div class="mb-6 flex items-center">
                                                        <div class="mr-4 flex h-12 w-12 items-center justify-center rounded-full bg-white/20">
                                                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path
                                                                    stroke-linecap="round"
                                                                    stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                                                                ></path>
                                                                <path
                                                                    stroke-linecap="round"
                                                                    stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                                                                ></path>
                                                            </svg>
                                                        </div>
                                                        <h3 class="text-2xl font-bold text-white">Our Vision</h3>
                                                    </div>

                                                    <p class="text-lg leading-relaxed text-green-50">
                                                        A model municipality known for good governance, economic prosperity, environmental
                                                        sustainability, and inclusive growth that uplifts the quality of life for all residents.
                                                    </p>

                                                    <!-- Decorative elements -->
                                                    <div
                                                        class="absolute top-4 right-4 h-20 w-20 rounded-full border border-white/20 opacity-50"
                                                    ></div>
                                                    <div
                                                        class="absolute bottom-4 left-4 h-16 w-16 rounded-full border border-white/20 opacity-30"
                                                    ></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- News Section -->
                                    <div
                                        class="news-section animate-section"
                                        :class="[
                                            // Animate the whole block in, though we will refine individual elements below
                                            'transform transition-all duration-800',
                                            newsVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                        ]"
                                    >
                                        <h3
                                            class="mt-14 mb-4 text-2xl font-bold text-gray-900"
                                            :class="[
                                                'transform transition-all duration-800',
                                                newsVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                            ]"
                                            style="transition-delay: 50ms"
                                        >
                                            {{ contentTitle }}
                                        </h3>
                                        <div v-if="loading" class="space-y-6">
                                            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                                                <div class="flex">
                                                    <div class="h-32 w-1/3 animate-pulse bg-gray-200"></div>
                                                    <div class="w-2/3 p-4">
                                                        <div class="mb-2 h-4 animate-pulse rounded bg-gray-200"></div>
                                                        <div class="mb-3 h-3 animate-pulse rounded bg-gray-200"></div>
                                                        <div class="mb-3 h-3 animate-pulse rounded bg-gray-200"></div>
                                                        <div class="flex items-center justify-between">
                                                            <div class="h-3 w-24 animate-pulse rounded bg-gray-200"></div>
                                                            <div class="h-3 w-20 animate-pulse rounded bg-gray-200"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div v-else-if="news.length === 0" class="py-8 text-center">
                                            <p class="text-gray-500">No news available at the moment.</p>
                                        </div>
                                        <div v-else class="space-y-6">
                                            <div
                                                v-for="(item, index) in news"
                                                :key="index"
                                                class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm transition-shadow hover:shadow-md"
                                                :class="[
                                                    // Apply the animation classes to the item container
                                                    'transform ease-out', // Keep 'transform ease-out' but remove 'transition-all duration-800' from the class list
                                                    newsVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                                ]"
                                                :style="{ 'transition-delay': newsVisible ? `${200 + index * 100}ms` : '0ms' }"
                                            >
                                                <div class="flex">
                                                    <div class="w-1/3">
                                                        <img
                                                            :src="(item.image || '/images/logo.png') + '?t=' + Date.now()"
                                                            :alt="item.title"
                                                            class="h-32 w-full object-cover"
                                                            @error="$event.target.src = '/images/logo.png'"
                                                        />
                                                    </div>
                                                    <div class="w-2/3 p-4">
                                                        <div class="mb-2 flex items-center">
                                                            <span class="mr-2 inline-block h-2 w-2 rounded-full bg-blue-500"></span>
                                                            <h4 class="font-semibold text-gray-900">{{ item.title }}</h4>
                                                        </div>
                                                        <p class="mb-3 text-sm leading-relaxed text-gray-600">
                                                            {{ item.excerpt }}
                                                        </p>
                                                        <div class="flex items-center justify-between">
                                                            <span class="text-xs text-gray-500">Posted: {{ formatDate(item.published_at) }}</span>
                                                            <a
                                                                :href="`/news/${item.slug}`"
                                                                class="text-xs font-medium text-blue-600 hover:text-blue-800"
                                                                >Read More →</a
                                                            >
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div
                                                class="executiveOrders-section animate-section mt-8 text-center"
                                                :class="[
                                                    'transform transition-all duration-800',
                                                    newsVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                                ]"
                                                style="transition-delay: 800ms"
                                            >
                                                <a
                                                    href="/news"
                                                    class="inline-flex items-center rounded-lg bg-blue-900 px-6 py-3 text-sm font-medium text-white transition-colors hover:bg-blue-500"
                                                >
                                                    <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                                        ></path>
                                                    </svg>
                                                    View All News
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Administrative Orders and Executive Orders Section -->
                                    <div class="mt-12">
                                        <div class="administrative-section animate-section">
                                            <h3
                                                class="mb-6 text-2xl font-bold text-gray-900"
                                                :class="[
                                                    'transform transition-all duration-800',
                                                    administrativeVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                                ]"
                                            >
                                                Administrative Orders & Executive Orders
                                            </h3>
                                        </div>
                                        <div class="grid gap-6 md:grid-cols-2">
                                            <!-- Administrative Orders -->
                                            <div class="rounded-lg border border-blue-200 bg-gradient-to-br from-blue-50 to-blue-100 p-6">
                                                <div class="mb-4 flex items-center">
                                                    <h4
                                                        class="administrativeOrders-section animate-section text-lg font-bold text-blue-900"
                                                        :class="[
                                                            'transform transition-all delay-200 duration-800',
                                                            administrativeOrdersVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                                        ]"
                                                    >
                                                        Administrative Orders
                                                    </h4>
                                                </div>
                                                <div class="administrativeOrders-section animate-section space-y-3">
                                                    <div
                                                        class="rounded-lg bg-white p-4 shadow-sm"
                                                        :class="[
                                                            'transform transition-all delay-400 duration-800',
                                                            administrativeOrdersVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                                        ]"
                                                    >
                                                        <div class="mb-2 flex items-start justify-between">
                                                            <h5 class="text-sm font-semibold text-gray-900">AO No. 2024-001</h5>
                                                            <span class="text-xs text-gray-500">July 30, 2024</span>
                                                        </div>
                                                        <p class="mb-2 text-xs text-gray-600">
                                                            Guidelines for Municipal Infrastructure Development Projects
                                                        </p>
                                                        <a href="#" class="text-xs font-medium text-blue-600 hover:text-blue-800">View Document →</a>
                                                    </div>
                                                    <div
                                                        class="rounded-lg bg-white p-4 shadow-sm"
                                                        :class="[
                                                            'transform transition-all delay-600 duration-800',
                                                            administrativeOrdersVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                                        ]"
                                                    >
                                                        <div class="mb-2 flex items-start justify-between">
                                                            <h5 class="text-sm font-semibold text-gray-900">AO No. 2024-002</h5>
                                                            <span class="text-xs text-gray-500">April 25, 2024</span>
                                                        </div>
                                                        <p class="mb-2 text-xs text-gray-600">Implementation of Enhanced Health Services Program</p>
                                                        <a href="#" class="text-xs font-medium text-blue-600 hover:text-blue-800">View Document →</a>
                                                    </div>
                                                    <div
                                                        class="rounded-lg bg-white p-4 shadow-sm"
                                                        :class="[
                                                            'transform transition-all delay-800 duration-800',
                                                            administrativeOrdersVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                                        ]"
                                                    >
                                                        <div class="mb-2 flex items-start justify-between">
                                                            <h5 class="text-sm font-semibold text-gray-900">AO No. 2024-003</h5>
                                                            <span class="text-xs text-gray-500">February 20, 2024</span>
                                                        </div>
                                                        <p class="mb-2 text-xs text-gray-600">
                                                            Environmental Protection and Waste Management Guidelines
                                                        </p>
                                                        <a href="#" class="text-xs font-medium text-blue-600 hover:text-blue-800">View Document →</a>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Executive Orders -->
                                            <div
                                                class="executiveOrders-section animate-section rounded-lg border border-green-200 bg-gradient-to-br from-green-50 to-green-100 p-6"
                                            >
                                                <div class="mb-4 flex items-center">
                                                    <h4
                                                        class="text-lg font-bold text-green-900"
                                                        :class="[
                                                            'transform transition-all delay-200 duration-800',
                                                            executiveOrdersVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                                        ]"
                                                    >
                                                        Executive Orders
                                                    </h4>
                                                </div>
                                                <div class="space-y-3">
                                                    <div
                                                        class="rounded-lg bg-white p-4 shadow-sm"
                                                        :class="[
                                                            'transform transition-all delay-400 duration-800',
                                                            executiveOrdersVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                                        ]"
                                                    >
                                                        <div class="mb-2 flex items-start justify-between">
                                                            <h5 class="text-sm font-semibold text-gray-900">EO No. 2024-001</h5>
                                                            <span class="text-xs text-gray-500">July 28, 2024</span>
                                                        </div>
                                                        <p class="mb-2 text-xs text-gray-600">Declaration of State of Calamity in Affected Areas</p>
                                                        <a href="#" class="text-xs font-medium text-green-600 hover:text-green-800"
                                                            >View Document →</a
                                                        >
                                                    </div>
                                                    <div
                                                        class="rounded-lg bg-white p-4 shadow-sm"
                                                        :class="[
                                                            'transform transition-all delay-600 duration-800',
                                                            executiveOrdersVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                                        ]"
                                                    >
                                                        <div class="mb-2 flex items-start justify-between">
                                                            <h5 class="text-sm font-semibold text-gray-900">EO No. 2024-002</h5>
                                                            <span class="text-xs text-gray-500">March 22, 2024</span>
                                                        </div>
                                                        <p class="mb-2 text-xs text-gray-600">
                                                            Establishment of Municipal Task Force for COVID-19 Response
                                                        </p>
                                                        <a href="#" class="text-xs font-medium text-green-600 hover:text-green-800"
                                                            >View Document →</a
                                                        >
                                                    </div>
                                                    <div
                                                        class="rounded-lg bg-white p-4 shadow-sm"
                                                        :class="[
                                                            'transform transition-all delay-800 duration-800',
                                                            executiveOrdersVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                                        ]"
                                                    >
                                                        <div class="mb-2 flex items-start justify-between">
                                                            <h5 class="text-sm font-semibold text-gray-900">EO No. 2024-003</h5>
                                                            <span class="text-xs text-gray-500">January 18, 2024</span>
                                                        </div>
                                                        <p class="mb-2 text-xs text-gray-600">Implementation of Educational Scholarship Program</p>
                                                        <a href="#" class="text-xs font-medium text-green-600 hover:text-green-800"
                                                            >View Document →</a
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- View All Orders Button -->
                                        <div
                                            class="executiveOrders-section animate-section mt-8 text-center"
                                            :class="[
                                                'transform transition-all delay-1200 duration-800',
                                                executiveOrdersVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                            ]"
                                        >
                                            <a
                                                href="/Administrative&ExecutiveOrder"
                                                class="inline-flex items-center rounded-lg bg-gray-900 px-6 py-3 text-sm font-medium text-white transition-colors hover:bg-gray-800"
                                            >
                                                <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                                    ></path>
                                                </svg>
                                                View All Administrative & Executive Orders
                                            </a>
                                        </div>
                                    </div>

                                    <!-- Online Services Section -->
                                    <div class="onlineServices-section animate-section mt-12">
                                        <h3
                                            class="mb-6 flex items-center text-2xl font-bold text-gray-900"
                                            :class="[
                                                'transform transition-all delay-200 duration-800',
                                                onlineServicesVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                            ]"
                                        >
                                            Online Services
                                        </h3>
                                        <p
                                            class="mb-8 text-gray-600"
                                            :class="[
                                                'transform transition-all delay-300 duration-800',
                                                onlineServicesVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                            ]"
                                        >
                                            Access our most popular government services online. Fast, secure, and convenient.
                                        </p>
                                        <div class="grid gap-6 md:grid-cols-3">
                                            <!-- Service 1: Business Permits -->
                                            <a href="/BusinessPermit" class="group">
                                                <div
                                                    class="overflow-hidden rounded-lg border border-gray-200 bg-white transition-all duration-300 group-hover:scale-105 hover:shadow-lg"
                                                    :class="[
                                                        'transform transition-all delay-400 duration-800',
                                                        onlineServicesVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                                    ]"
                                                >
                                                    <div class="flex h-48 items-center justify-center bg-gradient-to-br from-blue-50 to-blue-100">
                                                        <img
                                                            src="/images/businesspermit.webp"
                                                            alt="Business Permits"
                                                            class="h-full w-full object-cover"
                                                            onerror="this.src='/images/placeholder-business.jpg'"
                                                        />
                                                    </div>
                                                    <div class="p-6 text-center">
                                                        <h4 class="mb-2 text-lg font-semibold text-gray-900">Business Permits</h4>
                                                    </div>
                                                </div>
                                            </a>

                                            <!-- Service 2: Building Permits -->
                                            <a href="/BuildingPermit" class="group">
                                                <div
                                                    class="overflow-hidden rounded-lg border border-gray-200 bg-white transition-all duration-300 group-hover:scale-105 hover:shadow-lg"
                                                    :class="[
                                                        'transform transition-all delay-600 duration-800',
                                                        onlineServicesVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                                    ]"
                                                >
                                                    <div class="flex h-48 items-center justify-center bg-gradient-to-br from-green-50 to-green-100">
                                                        <img
                                                            src="/images/buildingPermit.jpg"
                                                            alt="Building Permits"
                                                            class="h-full w-full object-cover"
                                                            onerror="this.src='/images/placeholder-building.jpg'"
                                                        />
                                                    </div>
                                                    <div class="p-6 text-center">
                                                        <h4 class="mb-2 text-lg font-semibold text-gray-900">Building Permits</h4>
                                                    </div>
                                                </div>
                                            </a>

                                            <!-- Service 3: Real Property Tax -->
                                            <a href="/RealPropertyTax" class="group">
                                                <div
                                                    class="overflow-hidden rounded-lg border border-gray-200 bg-white transition-all duration-300 group-hover:scale-105 hover:shadow-lg"
                                                    :class="[
                                                        'transform transition-all delay-800 duration-800',
                                                        onlineServicesVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                                    ]"
                                                >
                                                    <div class="flex h-48 items-center justify-center bg-gradient-to-br from-purple-50 to-purple-100">
                                                        <img
                                                            src="/images/propertyTax.jpg"
                                                            alt="Real Property Tax"
                                                            class="h-full w-full object-cover"
                                                            onerror="this.src='/images/placeholder-tax.jpg'"
                                                        />
                                                    </div>
                                                    <div class="p-6 text-center">
                                                        <h4 class="mb-2 text-lg font-semibold text-gray-900">Real Property Tax</h4>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>

                                        <!-- View All Services Button -->
                                        <div
                                            class="mt-8 text-center"
                                            :class="[
                                                'transform transition-all delay-1000 duration-800',
                                                onlineServicesVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                            ]"
                                        >
                                            <a
                                                href="/OnlineServices"
                                                class="inline-flex items-center rounded-lg bg-blue-600 px-6 py-3 text-sm font-medium text-white transition-colors hover:bg-blue-700"
                                            >
                                                View All Online Services
                                            </a>
                                        </div>
                                    </div>

                                    <!-- Downloadable Forms Section -->
                                    <div class="forms-section animate-section mt-12">
                                        <h3
                                            class="mb-6 flex items-center text-2xl font-bold text-gray-900"
                                            :class="[
                                                'transform transition-all delay-200 duration-800',
                                                formsVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                            ]"
                                        >
                                            Downloadable Forms
                                        </h3>
                                        <p
                                            class="mb-8 text-gray-600"
                                            :class="[
                                                'transform transition-all delay-300 duration-800',
                                                formsVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                            ]"
                                        >
                                            Download official forms and documents. No need to visit the office - get everything you need right here.
                                        </p>

                                        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                                            <!-- Business Permit Application -->
                                            <div
                                                class="rounded-lg border border-gray-200 bg-white p-6 transition-all duration-300 hover:shadow-lg"
                                                :class="[
                                                    'transform transition-all delay-400 duration-800',
                                                    formsVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                                ]"
                                            >
                                                <div class="mb-4 flex items-start justify-between">
                                                    <div class="flex-1">
                                                        <h4 class="mb-2 text-lg font-semibold text-gray-900">Business Permit Application</h4>
                                                        <p class="mb-4 text-sm text-gray-600">
                                                            Application form for new business permits and renewals.
                                                        </p>
                                                    </div>
                                                </div>
                                                <a
                                                    href="/forms/business-permit-application.pdf"
                                                    class="inline-flex w-full items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700"
                                                >
                                                    <svg class="mr-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                                        ></path>
                                                    </svg>
                                                    PDF Format • 245 KB
                                                </a>
                                            </div>

                                            <!-- Building Permit Application -->
                                            <div
                                                class="rounded-lg border border-gray-200 bg-white p-6 transition-all duration-300 hover:shadow-lg"
                                                :class="[
                                                    'transform transition-all delay-600 duration-800',
                                                    formsVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                                ]"
                                            >
                                                <div class="mb-4 flex items-start justify-between">
                                                    <div class="flex-1">
                                                        <h4 class="mb-2 text-lg font-semibold text-gray-900">Building Permit Application</h4>
                                                        <p class="mb-4 text-sm text-gray-600">
                                                            Application form for construction and renovation permits.
                                                        </p>
                                                    </div>
                                                </div>
                                                <a
                                                    href="/forms/building-permit-application.pdf"
                                                    class="inline-flex w-full items-center justify-center rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-green-700"
                                                >
                                                    <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                                        ></path>
                                                    </svg>
                                                    PDF Format • 312 KB
                                                </a>
                                            </div>

                                            <!-- Real Property Tax Declaration -->
                                            <div
                                                class="rounded-lg border border-gray-200 bg-white p-6 transition-all duration-300 hover:shadow-lg"
                                                :class="[
                                                    'transform transition-all delay-800 duration-800',
                                                    formsVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                                ]"
                                            >
                                                <div class="mb-4 flex items-start justify-between">
                                                    <div class="flex-1">
                                                        <h4 class="mb-2 text-lg font-semibold text-gray-900">Real Property Tax Declaration</h4>
                                                        <p class="mb-4 text-sm text-gray-600">Declaration form for real property tax assessment.</p>
                                                    </div>
                                                </div>
                                                <a
                                                    href="/forms/real-property-tax-declaration.pdf"
                                                    class="inline-flex w-full items-center justify-center rounded-lg bg-purple-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-purple-700"
                                                >
                                                    <svg class="mr-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                                        ></path>
                                                    </svg>
                                                    PDF Format • 189 KB
                                                </a>
                                            </div>

                                            <!-- Health Certificate Application -->
                                            <div
                                                class="rounded-lg border border-gray-200 bg-white p-6 transition-all duration-300 hover:shadow-lg"
                                                :class="[
                                                    'transform transition-all delay-1000 duration-800',
                                                    formsVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                                ]"
                                            >
                                                <div class="mb-4 flex items-start justify-between">
                                                    <div class="flex-1">
                                                        <h4 class="mb-2 text-lg font-semibold text-gray-900">Health Certificate Application</h4>
                                                        <p class="mb-4 text-sm text-gray-600">
                                                            Application form for health certificates and medical clearances.
                                                        </p>
                                                    </div>
                                                </div>
                                                <a
                                                    href="/forms/health-certificate-application.pdf"
                                                    class="inline-flex w-full items-center justify-center rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-red-700"
                                                >
                                                    <svg class="mr-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                                        ></path>
                                                    </svg>
                                                    PDF Format • 156 KB
                                                </a>
                                            </div>

                                            <!-- Scholarship Application -->
                                            <div
                                                class="rounded-lg border border-gray-200 bg-white p-6 transition-all duration-300 hover:shadow-lg"
                                                :class="[
                                                    'transform transition-all delay-1200 duration-800',
                                                    formsVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                                ]"
                                            >
                                                <div class="mb-4 flex items-start justify-between">
                                                    <div class="flex-1">
                                                        <h4 class="mb-2 text-lg font-semibold text-gray-900">Scholarship Application</h4>
                                                        <p class="mb-4 text-sm text-gray-600">Application form for municipal scholarship programs.</p>
                                                    </div>
                                                </div>
                                                <a
                                                    href="/forms/scholarship-application.pdf"
                                                    class="inline-flex w-full items-center justify-center rounded-lg bg-yellow-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-yellow-700"
                                                >
                                                    <svg class="mr-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                                        ></path>
                                                    </svg>
                                                    PDF Format • 278 KB
                                                </a>
                                            </div>

                                            <!-- Complaint Form -->
                                            <div
                                                class="rounded-lg border border-gray-200 bg-white p-6 transition-all duration-300 hover:shadow-lg"
                                                :class="[
                                                    'transform transition-all delay-1400 duration-800',
                                                    formsVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                                ]"
                                            >
                                                <div class="mb-4 flex items-start justify-between">
                                                    <div class="flex-1">
                                                        <h4 class="mb-2 text-lg font-semibold text-gray-900">Complaint Form</h4>
                                                        <p class="mb-4 text-sm text-gray-600">Official form for filing complaints and grievances.</p>
                                                    </div>
                                                </div>
                                                <a
                                                    href="/forms/complaint-form.pdf"
                                                    class="inline-flex w-full items-center justify-center rounded-lg bg-orange-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-orange-700"
                                                >
                                                    <svg class="mr-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                                        ></path>
                                                    </svg>
                                                    PDF Format • 134 KB
                                                </a>
                                            </div>
                                        </div>

                                        <!-- View All Forms Button -->
                                        <div
                                            class="mt-8 text-center"
                                            :class="[
                                                'transform transition-all delay-1600 duration-800',
                                                formsVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                            ]"
                                        >
                                            <a
                                                href="/DownloadableForms"
                                                class="inline-flex items-center rounded-lg bg-green-600 px-6 py-3 text-sm font-medium text-white transition-colors hover:bg-green-700"
                                            >
                                                <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                                    ></path>
                                                </svg>
                                                View All Downloadable Forms
                                            </a>
                                        </div>
                                    </div>
                                    <MunicipalityMap />
                                </div>
                            </div>
                        </div>

                        <!-- Right Sidebar (1 column) -->
                        <div class="lg:col-span-1">
                            <div class="space-y-6">
                                <!-- Four Content Boxes Section -->
                                <div
                                    class="rightsidebar-section animate-section space-x-4"
                                    :class="[
                                        'transform transition-all delay-700 duration-800',
                                        rightsidebarVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                    ]"
                                >
                                    <!-- Transparency Seal -->
                                    <a href="/TransparencySeal" class="block w-full">
                                        <img
                                            src="/images/transparency-seal.jpg"
                                            alt="Transparency Seal"
                                            class="h-68 w-68"
                                            onerror="this.src='/images/placeholder-seal.jpg'"
                                        />
                                    </a>

                                    <!-- Certificate of Registration -->
                                    <a
                                        href="/CertificateOfRegistration"
                                        class="block w-full"
                                        :class="[
                                            'transform transition-all delay-800 duration-800',
                                            rightsidebarVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                        ]"
                                    >
                                        <img
                                            src="/images/certificate-registration.jpg"
                                            alt="Certificate of Registration"
                                            class="w-68"
                                            onerror="this.src='/images/placeholder-certificate.jpg'"
                                        />
                                    </a>

                                    <!-- Safety Seal -->
                                    <a
                                        href="/SafetySeal"
                                        class="block w-full"
                                        :class="[
                                            'transform transition-all delay-900 duration-800',
                                            rightsidebarVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                        ]"
                                    >
                                        <img
                                            src="/images/Safety-seal.png"
                                            alt="Safety Seal"
                                            class="w-68"
                                            onerror="this.src='/images/placeholder-safety.jpg'"
                                        />
                                    </a>

                                    <!-- Citizen's Charter -->
                                    <a
                                        href="/CitizensCharter"
                                        class="mt-5 block w-full"
                                        :class="[
                                            'transform transition-all delay-1000 duration-800',
                                            rightsidebarVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                        ]"
                                    >
                                        <img
                                            src="/images/citizens-charter.png"
                                            alt="Citizen's Charter"
                                            class="w-68"
                                            onerror="this.src='/images/placeholder-charter.jpg'"
                                        />
                                    </a>
                                </div>

                                <!-- Archives Section -->
                                <div
                                    class="archive-section animate-section rounded-lg bg-gradient-to-br from-gray-50 to-gray-100 p-6 shadow-lg"
                                    :class="[
                                        'transform transition-all delay-400 duration-800',
                                        archiveVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                    ]"
                                >
                                    <div class="mb-4 flex items-center justify-between">
                                        <h3 class="text-lg font-bold text-gray-900">Archives</h3>
                                        <svg class="h-6 w-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"
                                            ></path>
                                        </svg>
                                    </div>

                                    <div class="mb-4">
                                        <label for="archive-month" class="mb-2 block text-sm font-medium text-gray-700">Select Month</label>
                                        <select
                                            id="archive-month"
                                            v-model="selectedArchiveMonth"
                                            @change="navigateToArchive"
                                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-gray-500 focus:ring-2 focus:ring-gray-500 focus:outline-none"
                                        >
                                            <option value="">Choose a month...</option>
                                            <option value="2024-07">July 2024</option>
                                            <option value="2024-06">June 2024</option>
                                            <option value="2024-05">May 2024</option>
                                            <option value="2024-04">April 2024</option>
                                            <option value="2024-03">March 2024</option>
                                            <option value="2024-02">February 2024</option>
                                            <option value="2024-01">January 2024</option>
                                            <option value="2023-12">December 2023</option>
                                            <option value="2023-11">November 2023</option>
                                            <option value="2023-10">October 2023</option>
                                            <option value="2023-09">September 2023</option>
                                            <option value="2023-08">August 2023</option>
                                        </select>
                                    </div>

                                    <div class="rounded-lg bg-white p-4 shadow-sm">
                                        <div class="mb-2 flex items-center justify-between">
                                            <h4 class="text-sm font-semibold text-gray-900">Recent Archives</h4>
                                            <span class="text-xs text-gray-500">Last updated: Today</span>
                                        </div>
                                        <div class="space-y-2">
                                            <div class="flex items-center justify-between text-xs">
                                                <span class="text-gray-600">July 2024</span>
                                                <span class="text-gray-500">15 documents</span>
                                            </div>
                                            <div class="flex items-center justify-between text-xs">
                                                <span class="text-gray-600">June 2024</span>
                                                <span class="text-gray-500">23 documents</span>
                                            </div>
                                            <div class="flex items-center justify-between text-xs">
                                                <span class="text-gray-600">May 2024</span>
                                                <span class="text-gray-500">18 documents</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-4 text-center">
                                        <a
                                            href="/Archives"
                                            class="inline-flex items-center rounded-lg bg-gray-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-gray-700"
                                        >
                                            <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"
                                                ></path>
                                            </svg>
                                            Browse All Archives
                                        </a>
                                    </div>
                                </div>
                                <!-- Google Weather Style Widget (Light Mode) -->
                                <div class="rounded-lg bg-white p-6 text-gray-800 shadow-lg">
                                    <div class="mb-6 flex items-center justify-between">
                                        <h3 class="text-xl font-bold">Weather</h3>
                                        <div class="text-sm text-gray-500">Thursday 2:00 PM</div>
                                    </div>

                                    <!-- Current Weather Section -->
                                    <div class="mb-6 flex items-center justify-between">
                                        <div class="flex items-center space-x-4">
                                            <div class="text-6xl text-gray-500">☁️</div>
                                            <div>
                                                <div class="text-4xl font-bold">32°C</div>
                                                <div class="text-sm text-gray-500">Cloudy</div>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <div class="mb-1 text-sm text-gray-500">Precipitation: 0%</div>
                                            <div class="mb-1 text-sm text-gray-500">Humidity: 75%</div>
                                            <div class="text-sm text-gray-500">Wind: 24 km/h</div>
                                        </div>
                                    </div>

                                    <!-- Temperature Toggle -->
                                    <div class="mb-4 flex justify-end">
                                        <div class="rounded-lg bg-gray-200 p-1">
                                            <button class="rounded bg-blue-600 px-3 py-1 text-sm text-white">°C</button>
                                            <button class="px-3 py-1 text-sm text-gray-600">°F</button>
                                        </div>
                                    </div>

                                    <!-- Hourly Forecast Tabs -->
                                    <div class="mb-4 flex space-x-6 border-b border-gray-300">
                                        <button class="border-b-2 border-blue-600 pb-2 text-sm font-medium text-blue-600">Temperature</button>
                                        <button class="text-sm text-gray-500">Precipitation</button>
                                        <button class="text-sm text-gray-500">Wind</button>
                                    </div>

                                    <!-- Hourly Temperature Graph -->
                                    <div class="mb-6">
                                        <div class="relative h-32 rounded-lg bg-gradient-to-t from-yellow-500/20 to-transparent p-4">
                                            <!-- Temperature line would be here in a real implementation -->
                                            <div class="absolute right-4 bottom-4 left-4 flex justify-between text-xs text-gray-500">
                                                <span>3 PM</span>
                                                <span>6 PM</span>
                                                <span>9 PM</span>
                                                <span>12 AM</span>
                                                <span>3 AM</span>
                                                <span>6 AM</span>
                                                <span>9 AM</span>
                                                <span>12 PM</span>
                                            </div>
                                            <div class="absolute top-4 right-4 left-4 flex justify-between text-xs text-gray-500">
                                                <span>32°</span>
                                                <span>29°</span>
                                                <span>27°</span>
                                                <span>27°</span>
                                                <span>26°</span>
                                                <span>26°</span>
                                                <span>28°</span>
                                                <span>31°</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- 7-Day Forecast -->
                                    <div class="space-y-2">
                                        <div class="flex items-center justify-between rounded-lg bg-gray-100 p-3">
                                            <div class="flex items-center space-x-3">
                                                <span class="w-8 text-sm font-medium text-gray-600">Thu</span>
                                                <span class="text-xl">☁️</span>
                                            </div>
                                            <div class="text-right">
                                                <span class="text-sm font-medium">32°</span>
                                                <span class="ml-2 text-sm text-gray-500">26°</span>
                                            </div>
                                        </div>

                                        <div class="flex items-center justify-between rounded-lg bg-gray-100 p-3">
                                            <div class="flex items-center space-x-3">
                                                <span class="w-8 text-sm font-medium text-gray-600">Fri</span>
                                                <span class="text-xl">🌧️</span>
                                            </div>
                                            <div class="text-right">
                                                <span class="text-sm font-medium">32°</span>
                                                <span class="ml-2 text-sm text-gray-500">25°</span>
                                            </div>
                                        </div>

                                        <div class="flex items-center justify-between rounded-lg bg-gray-100 p-3">
                                            <div class="flex items-center space-x-3">
                                                <span class="w-8 text-sm font-medium text-gray-600">Sat</span>
                                                <span class="text-xl">⛅</span>
                                            </div>
                                            <div class="text-right">
                                                <span class="text-sm font-medium">32°</span>
                                                <span class="ml-2 text-sm text-gray-500">24°</span>
                                            </div>
                                        </div>

                                        <div class="flex items-center justify-between rounded-lg bg-gray-100 p-3">
                                            <div class="flex items-center space-x-3">
                                                <span class="w-8 text-sm font-medium text-gray-600">Sun</span>
                                                <span class="text-xl">⛅</span>
                                            </div>
                                            <div class="text-right">
                                                <span class="text-sm font-medium">32°</span>
                                                <span class="ml-2 text-sm text-gray-500">24°</span>
                                            </div>
                                        </div>

                                        <div class="flex items-center justify-between rounded-lg bg-gray-100 p-3">
                                            <div class="flex items-center space-x-3">
                                                <span class="w-8 text-sm font-medium text-gray-600">Mon</span>
                                                <span class="text-xl">⛅</span>
                                            </div>
                                            <div class="text-right">
                                                <span class="text-sm font-medium">32°</span>
                                                <span class="ml-2 text-sm text-gray-500">23°</span>
                                            </div>
                                        </div>

                                        <div class="flex items-center justify-between rounded-lg bg-gray-100 p-3">
                                            <div class="flex items-center space-x-3">
                                                <span class="w-8 text-sm font-medium text-gray-600">Tue</span>
                                                <span class="text-xl">⛅</span>
                                            </div>
                                            <div class="text-right">
                                                <span class="text-sm font-medium">32°</span>
                                                <span class="ml-2 text-sm text-gray-500">24°</span>
                                            </div>
                                        </div>

                                        <div class="flex items-center justify-between rounded-lg bg-gray-100 p-3">
                                            <div class="flex items-center space-x-3">
                                                <span class="w-8 text-sm font-medium text-gray-600">Wed</span>
                                                <span class="text-xl">⛅</span>
                                            </div>
                                            <div class="text-right">
                                                <span class="text-sm font-medium">32°</span>
                                                <span class="ml-2 text-sm text-gray-500">23°</span>
                                            </div>
                                        </div>

                                        <div class="flex items-center justify-between rounded-lg bg-gray-100 p-3">
                                            <div class="flex items-center space-x-3">
                                                <span class="w-8 text-sm font-medium text-gray-600">Thu</span>
                                                <span class="text-xl">🌧️</span>
                                            </div>
                                            <div class="text-right">
                                                <span class="text-sm font-medium">32°</span>
                                                <span class="ml-2 text-sm text-gray-500">23°</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Office Hours -->
                                <div
                                    class="hours-section animate-section rounded-lg bg-white p-6 shadow-lg"
                                    :class="[
                                        'transform transition-all delay-200 duration-800',
                                        hoursVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                    ]"
                                >
                                    <h3 class="mb-4 text-lg font-bold text-gray-900">Office Hours</h3>
                                    <div class="space-y-2 text-sm">
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Monday - Friday</span>
                                            <span class="font-medium">8:00 AM - 5:00 PM</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Saturday</span>
                                            <span class="font-medium">8:00 AM - 12:00 PM</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Sunday</span>
                                            <span class="font-medium">Closed</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Municipal Calendar -->
                                <div class="calendar-section animate-section rounded-lg bg-gradient-to-br from-purple-50 to-purple-100 p-6 shadow-lg">
                                    <div class="mb-4 flex items-center justify-between">
                                        <h3
                                            class="text-lg font-bold text-purple-900"
                                            :class="[
                                                'transform transition-all delay-200 duration-800',
                                                calendarVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                            ]"
                                        >
                                            Municipal Calendar
                                        </h3>
                                        <button
                                            @click="openCalendarPopup"
                                            class="cursor-pointer focus:outline-none"
                                            :class="[
                                                'transform transition-all delay-400 duration-800',
                                                calendarVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                            ]"
                                        >
                                            <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                                <line x1="3" y1="10" x2="21" y2="10"></line>
                                            </svg>
                                        </button>
                                        <div
                                            v-if="showCalendarPopup"
                                            class="bg-opacity-50 fixed inset-0 z-50 flex items-center justify-center bg-black"
                                        >
                                            <div class="w-80 rounded-lg bg-white p-6 shadow-lg">
                                                <div class="mb-4 flex items-center justify-between">
                                                    <button @click="closeCalendarPopup" class="text-gray-600 hover:text-gray-900">&times;</button>
                                                    <div class="flex items-center space-x-4">
                                                        <button @click="prevMonth" class="rounded p-1 hover:bg-gray-200" title="Previous Month">
                                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path
                                                                    stroke-linecap="round"
                                                                    stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M15 19l-7-7 7-7"
                                                                ></path>
                                                            </svg>
                                                        </button>
                                                        <h4 class="font-semibold text-gray-900">{{ calendarHeader }}</h4>
                                                        <button @click="nextMonth" class="rounded p-1 hover:bg-gray-200" title="Next Month">
                                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path
                                                                    stroke-linecap="round"
                                                                    stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M9 5l7 7-7 7"
                                                                ></path>
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="mb-2 grid grid-cols-7 gap-1 text-center text-xs font-semibold text-gray-500">
                                                    <div>Sun</div>
                                                    <div>Mon</div>
                                                    <div>Tue</div>
                                                    <div>Wed</div>
                                                    <div>Thu</div>
                                                    <div>Fri</div>
                                                    <div>Sat</div>
                                                </div>
                                                <div class="grid grid-cols-7 gap-1 text-center text-sm">
                                                    <template v-for="blank in startDayOfMonth(calendarMonth, calendarYear)" :key="'b' + blank">
                                                        <div></div>
                                                    </template>
                                                    <template v-for="day in daysInMonth(calendarMonth, calendarYear)" :key="'d' + day">
                                                        <button
                                                            @click="selectDate(day)"
                                                            class="rounded p-1 hover:bg-purple-200"
                                                            :class="{
                                                                'bg-purple-300 text-white':
                                                                    selectedDate &&
                                                                    selectedDate.getDate() === day &&
                                                                    selectedDate.getMonth() === calendarMonth &&
                                                                    selectedDate.getFullYear() === calendarYear,
                                                            }"
                                                        >
                                                            {{ day }}
                                                        </button>
                                                    </template>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Current Month Header -->
                                    <div
                                        class="mb-4 rounded-lg bg-white p-3 shadow-sm"
                                        :class="[
                                            'transform transition-all delay-600 duration-800',
                                            calendarVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                        ]"
                                    >
                                        <div class="flex items-center justify-between">
                                            <h4 class="font-semibold text-gray-900">{{ calendarHeader }}</h4>
                                            <div class="flex space-x-1">
                                                <button @click="prevMonth" class="p-1 text-gray-400 hover:text-gray-600 focus:outline-none">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M15 19l-7-7 7-7"
                                                        ></path>
                                                    </svg>
                                                </button>
                                                <button @click="nextMonth" class="p-1 text-gray-400 hover:text-gray-600 focus:outline-none">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Upcoming Events -->
                                    <div class="space-y-3">
                                        <div
                                            class="rounded-lg border-l-4 border-blue-500 bg-white p-4 shadow-sm"
                                            :class="[
                                                'transform transition-all delay-800 duration-800',
                                                calendarVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                            ]"
                                        >
                                            <div class="flex items-start justify-between">
                                                <div class="flex-1">
                                                    <div v-if="eventsLoading" class="py-8 text-center">
                                                        <p>Loading upcoming events...</p>
                                                    </div>
                                                    <div v-else-if="groupedEvents.length === 0" class="py-8 text-center">
                                                        <p>No upcoming events scheduled at this time.</p>
                                                    </div>
                                                    <div v-else>
                                                        <div v-for="group in groupedEvents" :key="group.monthYear" class="mb-8">
                                                            <h3 class="mb-4 border-b pb-2 text-xl font-semibold text-primary">
                                                                {{ group.monthYear }}
                                                            </h3>
                                                            <div
                                                                v-for="event in group.events"
                                                                :key="event.id"
                                                                class="group mb-6 flex items-start rounded-lg p-2 transition duration-300 hover:bg-gray-50"
                                                            >
                                                                <div
                                                                    class="mr-4 flex h-16 w-16 flex-shrink-0 flex-col items-center justify-center rounded-lg bg-blue-500 text-white"
                                                                >
                                                                    <span class="text-sm font-light">
                                                                        {{ new Date(event.start_date).toLocaleString('en-US', { month: 'short' }) }}
                                                                    </span>
                                                                    <span class="-mt-1 text-2xl font-bold">
                                                                        {{ new Date(event.start_date).getDate() }}
                                                                    </span>
                                                                </div>

                                                                <div>
                                                                    <a
                                                                        :href="`/events/${event.slug}`"
                                                                        class="text-lg font-bold text-gray-800 transition duration-300 hover:text-blue-600"
                                                                    >
                                                                        {{ event.title }}
                                                                    </a>
                                                                    <p class="mt-1 line-clamp-2 text-sm text-gray-600">
                                                                        {{ event.excerpt || event.description }}
                                                                    </p>
                                                                    <p class="mt-1 text-xs text-gray-500">
                                                                        <span class="font-medium">Time:</span>
                                                                        {{ new Date(event.start_date).toLocaleTimeString() }} |
                                                                        <span class="font-medium">Location:</span> {{ event.location }}
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="mb-1 flex items-center space-x-2">
                                                        <span class="inline-block h-2 w-2 rounded-full bg-blue-500"></span>
                                                        <span class="text-xs font-medium text-blue-600">August 5, 2024</span>
                                                    </div>
                                                    <h5 class="mb-1 text-sm font-semibold text-gray-900">Municipal Council Meeting</h5>
                                                    <p class="mb-2 text-xs text-gray-600">
                                                        Regular session to discuss local ordinances and community development projects.
                                                    </p>
                                                    <div class="flex items-center space-x-2 text-xs text-gray-500">
                                                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path
                                                                stroke-linecap="round"
                                                                stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                                                            ></path>
                                                        </svg>
                                                        <span>9:00 AM - 12:00 PM</span>
                                                    </div>
                                                </div>
                                                <div class="text-right">
                                                    <span class="inline-block rounded-full bg-blue-100 px-2 py-1 text-xs font-medium text-blue-800"
                                                        >Official</span
                                                    >
                                                </div>
                                            </div>
                                        </div>

                                        <div
                                            class="rounded-lg border-l-4 border-green-500 bg-white p-4 shadow-sm"
                                            :class="[
                                                'transform transition-all delay-1000 duration-800',
                                                calendarVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                            ]"
                                        >
                                            <div class="flex items-start justify-between">
                                                <div class="flex-1">
                                                    <div class="mb-1 flex items-center space-x-2">
                                                        <span class="inline-block h-2 w-2 rounded-full bg-green-500"></span>
                                                        <span class="text-xs font-medium text-green-600">August 12, 2024</span>
                                                    </div>
                                                    <h5 class="mb-1 text-sm font-semibold text-gray-900">Health and Wellness Fair</h5>
                                                    <p class="mb-2 text-xs text-gray-600">
                                                        Free health check-ups, vaccinations, and wellness activities for all residents.
                                                    </p>
                                                    <div class="flex items-center space-x-2 text-xs text-gray-500">
                                                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path
                                                                stroke-linecap="round"
                                                                stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                                                            ></path>
                                                        </svg>
                                                        <span>8:00 AM - 4:00 PM</span>
                                                    </div>
                                                </div>
                                                <div class="text-right">
                                                    <span class="inline-block rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-800"
                                                        >Community</span
                                                    >
                                                </div>
                                            </div>
                                        </div>

                                        <div
                                            class="rounded-lg border-l-4 border-purple-500 bg-white p-4 shadow-sm"
                                            :class="[
                                                'transform transition-all delay-1200 duration-800',
                                                calendarVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                            ]"
                                        >
                                            <div class="flex items-start justify-between">
                                                <div class="flex-1">
                                                    <div class="mb-1 flex items-center space-x-2">
                                                        <span class="inline-block h-2 w-2 rounded-full bg-purple-500"></span>
                                                        <span class="text-xs font-medium text-purple-600">August 19, 2024</span>
                                                    </div>
                                                    <h5 class="mb-1 text-sm font-semibold text-gray-900">Educational Scholarship Program</h5>
                                                    <p class="mb-2 text-xs text-gray-600">
                                                        Application deadline for municipal scholarship program for deserving students.
                                                    </p>
                                                    <div class="flex items-center space-x-2 text-xs text-gray-500">
                                                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path
                                                                stroke-linecap="round"
                                                                stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                                                            ></path>
                                                        </svg>
                                                        <span>Deadline: 5:00 PM</span>
                                                    </div>
                                                </div>
                                                <div class="text-right">
                                                    <span
                                                        class="inline-block rounded-full bg-purple-100 px-2 py-1 text-xs font-medium text-purple-800"
                                                        >Education</span
                                                    >
                                                </div>
                                            </div>
                                        </div>

                                        <div
                                            class="rounded-lg border-l-4 border-orange-500 bg-white p-4 shadow-sm"
                                            :class="[
                                                'transform transition-all delay-1400 duration-800',
                                                calendarVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                            ]"
                                        >
                                            <div class="flex items-start justify-between">
                                                <div class="flex-1">
                                                    <div class="mb-1 flex items-center space-x-2">
                                                        <span class="inline-block h-2 w-2 rounded-full bg-orange-500"></span>
                                                        <span class="text-xs font-medium text-orange-600">August 26, 2024</span>
                                                    </div>
                                                    <h5 class="mb-1 text-sm font-semibold text-gray-900">Infrastructure Project Groundbreaking</h5>
                                                    <p class="mb-2 text-xs text-gray-600">
                                                        Ceremony for the new municipal road improvement project in Barangay San Jose.
                                                    </p>
                                                    <div class="flex items-center space-x-2 text-xs text-gray-500">
                                                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path
                                                                stroke-linecap="round"
                                                                stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                                                            ></path>
                                                        </svg>
                                                        <span>10:00 AM - 11:30 AM</span>
                                                    </div>
                                                </div>
                                                <div class="text-right">
                                                    <span
                                                        class="inline-block rounded-full bg-orange-100 px-2 py-1 text-xs font-medium text-orange-800"
                                                        >Infrastructure</span
                                                    >
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- View All Events Button -->
                                    <div
                                        class="mt-4 text-center"
                                        :class="[
                                            'transform transition-all delay-1600 duration-800',
                                            calendarVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                        ]"
                                    >
                                        <a
                                            href="/events"
                                            class="inline-flex items-center rounded-lg bg-green-600 px-4 py-2 text-xs font-medium text-white transition-colors hover:bg-green-700"
                                        >
                                            <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                                <line x1="3" y1="10" x2="21" y2="10"></line>
                                            </svg>
                                            View All Events
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Custom animations */
@keyframes float {
    0%,
    100% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-10px);
    }
}

@keyframes pulse-glow {
    0%,
    100% {
        box-shadow: 0 0 20px rgba(59, 130, 246, 0.3);
    }
    50% {
        box-shadow: 0 0 40px rgba(59, 130, 246, 0.6);
    }
}

.animate-float {
    animation: float 3s ease-in-out infinite;
}

.animate-pulse-glow {
    animation: pulse-glow 2s ease-in-out infinite;
}

/* Glassmorphism effects */
.backdrop-blur-sm {
    backdrop-filter: blur(8px);
}

/* Smooth scrolling */
html {
    scroll-behavior: smooth;
}

/* Custom gradient text */
.bg-clip-text {
    -webkit-background-clip: text;
    background-clip: text;
}

/* Enhanced hover effects */
.group:hover .group-hover\:scale-110 {
    transform: scale(1.1);
}

.group:hover .group-hover\:opacity-100 {
    opacity: 1;
}

.group:hover .group-hover\:translate-y-0 {
    transform: translateY(0);
}

/* Responsive improvements */
@media (max-width: 768px) {
    .text-5xl {
        font-size: 2.5rem;
    }

    .text-7xl {
        font-size: 3.5rem;
    }
}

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
