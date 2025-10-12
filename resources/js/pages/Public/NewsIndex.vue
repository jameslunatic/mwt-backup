<script setup>
import { Link } from '@inertiajs/vue3'; // For pagination links
import { computed, defineProps, onMounted, ref } from 'vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import BackToTop from './sections/BackToTop.vue';
import MastHead from './sections/MastHead.vue';
import RightSideBar from './sections/RightSideBar.vue';
import StandardFooter from './sections/StandardFooter.vue';
import TopBar from './sections/TopBar.vue';

const props = defineProps({
    news: {
        // This contains the paginator object from Laravel
        type: Object,
        required: true,
    },
    // You can also access metaTitle and metaDescription if you need them
});

// Local State for Animation
const newsIndexVisible = ref(false);
const selectedYear = ref('');
const contentRef = ref(null);

// --- Logic to group articles by Month/Year (Archive) ---
const archivedNews = computed(() => {
    const groups = {};

    props.news.data.forEach((article) => {
        const date = new Date(article.published_at);
        const year = date.getFullYear();
        const month = date.toLocaleString('en-US', { month: 'long' });
        const key = `${month} ${year}`;

        if (!groups[key]) {
            groups[key] = [];
        }
        groups[key].push(article);
    });

    return groups;
});

const archivedNewsByYear = computed(() => {
    const yearlyArchives = {};

    // 1. Group articles by year and count the totals
    for (const monthYear in archivedNews.value) {
        const articles = archivedNews.value[monthYear];
        const year = monthYear.split(' ')[1]; // Extracts the year from "Month YYYY"

        if (!yearlyArchives[year]) {
            yearlyArchives[year] = {
                total: 0,
                months: {}, // Store monthly data under the year
            };
        }

        yearlyArchives[year].total += articles.length;
        yearlyArchives[year].months[monthYear] = articles;
    }

    // 2. Convert to a sorted array for the dropdown
    return Object.keys(yearlyArchives)
        .sort((a, b) => b - a) // Sort by year descending (e.g., 2025, 2024, ...)
        .map((year) => ({
            year: year,
            total: yearlyArchives[year].total,
        }));
});

const handleYearChange = () => {
    if (selectedYear.value) {
        // Navigate to an archive route filtered by the selected year
        // Adjust the route name and parameter as needed for your Laravel backend
        router.get(route('public.news.archive.year', { year: selectedYear.value }));
    }
};

// Assuming the newest article is the first one in the list
const latestNews = computed(() => props.news.data[0]);

// Remaining articles for the current page
const otherNews = computed(() => props.news.data.slice(1));

onMounted(() => {
    setTimeout(() => {
        if (contentRef.value) {
            const observer = new IntersectionObserver(
                ([entry]) => {
                    if (entry.isIntersecting) {
                        newsIndexVisible.value = true;
                        observer.unobserve(entry.target);
                    }
                },
                {
                    rootMargin: '0px',
                    threshold: 0.1,
                },
            );
            observer.observe(contentRef.value);
        } else {
            newsIndexVisible.value = true;
        }
    }, 100);
});
</script>

<template>
    <TopBar />
    <MastHead />

    <div class="bg-gray-50 py-16">
        <div class="container mx-auto px-4">
            <div ref="contentRef">
                <h1
                    class="mb-8 text-4xl font-extrabold text-gray-900"
                    :class="[
                        'transform transition-all duration-800 ease-out',
                        newsIndexVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                    ]"
                    style="transition-delay: 50ms"
                >
                    Latest News & Updates
                </h1>

                <div class="grid gap-8 lg:grid-cols-5">
                    <div class="lg:col-span-4">
                        <div
                            v-if="latestNews"
                            class="mb-8 rounded-lg border-t-4 border-blue-500 bg-white p-8 shadow-lg"
                            :class="[
                                'transform ease-out', // Use 'ease-out' but remove transition duration from class
                                newsIndexVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                            :style="{
                                // Explicitly define transition to ensure delay is respected (Fix for simultaneous animation)
                                transition: newsIndexVisible ? `transform 800ms ease-out, opacity 800ms ease-out` : 'none',
                                'transition-delay': newsIndexVisible ? `150ms` : '0ms',
                            }"
                        >
                            <h2 class="mb-2 text-2xl font-bold text-gray-800">{{ latestNews.title }}</h2>
                            <p class="mb-4 text-sm text-gray-500">
                                Posted: {{ new Date(latestNews.published_at).toLocaleDateString('en-US', { dateStyle: 'long' }) }}
                            </p>
                            <img
                                v-if="latestNews.image"
                                :src="latestNews.image"
                                :alt="latestNews.title"
                                class="mb-4 h-64 w-full rounded object-cover"
                            />
                            <p class="mb-4 text-gray-600">{{ latestNews.excerpt }}</p>
                            <Link :href="route('public.news.show', { news: latestNews.slug })" class="font-medium text-blue-600 hover:text-blue-800">
                                Read More →
                            </Link>
                        </div>

                        <div
                            v-for="(article, index) in otherNews"
                            :key="article.id"
                            class="mb-6 rounded-lg bg-white p-6 shadow-md"
                            :class="['transform ease-out', newsIndexVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0']"
                            :style="{
                                transition: newsIndexVisible ? `transform 800ms ease-out, opacity 800ms ease-out` : 'none',
                                'transition-delay': newsIndexVisible ? `${300 + index * 100}ms` : '0ms',
                            }"
                        >
                            <h3 class="mb-1 text-xl font-semibold text-gray-800">{{ article.title }}</h3>
                            <p class="mb-3 text-sm text-gray-500">
                                Posted: {{ new Date(article.published_at).toLocaleDateString('en-US', { dateStyle: 'long' }) }}
                            </p>
                            <p class="mb-3 text-gray-600">{{ article.excerpt }}</p>
                            <Link :href="route('public.news.show', { news: article.slug })" class="text-sm text-blue-600 hover:text-blue-800">
                                Read More →
                            </Link>
                        </div>

                        <div
                            class="mt-8 flex justify-center"
                            :class="[
                                'transform transition-all duration-800 ease-out',
                                newsIndexVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                            style="transition-delay: 800ms"
                        >
                            <Component
                                v-for="link in props.news.links"
                                :is="link.url ? Link : 'span'"
                                :href="link.url"
                                v-html="link.label"
                                :class="{
                                    'mx-1 rounded px-3 py-1': true,
                                    'bg-blue-500 text-white': link.active,
                                    'bg-gray-200 text-gray-700 hover:bg-gray-300': !link.active && link.url,
                                }"
                            />
                        </div>
                    </div>

                    <div class="lg:col-span-1">
                        <RightSideBar
                            :class="[
                                'transform transition-all duration-800 ease-out',
                                newsIndexVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                            style="transition-delay: 400ms"
                        />
                        <div
                            class="archives-section animate-section mt-10 rounded-lg bg-gradient-to-br from-gray-50 to-gray-100 p-6 shadow-lg"
                            :class="[
                                'transform transition-all delay-400 duration-800',
                                newsIndexVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                        >
                            <div class="mb-4 flex items-center justify-between">
                                <h3 class="text-lg font-bold text-gray-900">News Archives</h3>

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
                                <label for="archive-year" class="mb-2 block text-sm font-medium text-gray-700">Select Year</label>
                                <select
                                    id="archive-year"
                                    v-model="selectedYear"
                                    @change="handleYearChange"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-gray-500 focus:outline-none"
                                >
                                    <option value="">Choose a year...</option>
                                    <!-- Loop through the NEW archivedNewsByYear computed property -->
                                    <option v-for="archiveYear in archivedNewsByYear" :key="archiveYear.year" :value="archiveYear.year">
                                        {{ archiveYear.year }} ({{ archiveYear.total }})
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <AgencyFooter />
    <StandardFooter />
    <BackToTop />
</template>
