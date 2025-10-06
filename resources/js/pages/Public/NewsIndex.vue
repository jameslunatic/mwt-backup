<script setup>
import { Link } from '@inertiajs/vue3'; // For pagination links
import { computed, defineProps } from 'vue';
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

// --- Logic to group articles by Month/Year (Archive) ---
const archivedNews = computed(() => {
    // We'll only show the current page's items, but ideally you'd fetch all
    // unique published_at dates from a separate endpoint for a full archive listing.

    // For this demonstration, we'll assume we only categorize the currently loaded page's news items.
    // NOTE: For a *full* archive list, you'd need a separate database query/endpoint
    // to retrieve all unique month/year combinations and link to paginated results.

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

// Assuming the newest article is the first one in the list
const latestNews = computed(() => props.news.data[0]);

// Remaining articles for the current page
const otherNews = computed(() => props.news.data.slice(1));
</script>

<template>
    <TopBar />
    <MastHead />

    <div class="bg-gray-50 py-16">
        <div class="container mx-auto px-4">
            <h1 class="mb-8 text-4xl font-extrabold text-gray-900">Latest News & Updates</h1>

            <div class="grid gap-8 lg:grid-cols-4">
                <div class="lg:col-span-3">
                    <div v-if="latestNews" class="mb-8 rounded-lg border-t-4 border-blue-500 bg-white p-8 shadow-lg">
                        <h2 class="mb-2 text-2xl font-bold text-gray-800">{{ latestNews.title }}</h2>
                        <p class="mb-4 text-sm text-gray-500">
                            Posted: {{ new Date(latestNews.published_at).toLocaleDateString('en-US', { dateStyle: 'long' }) }}
                        </p>
                        <img v-if="latestNews.image" :src="latestNews.image" :alt="latestNews.title" class="mb-4 h-64 w-full rounded object-cover" />
                        <p class="mb-4 text-gray-600">{{ latestNews.excerpt }}</p>
                        <Link :href="route('public.news.show', { news: latestNews.slug })" class="font-medium text-blue-600 hover:text-blue-800">
                            Read More →
                        </Link>
                    </div>

                    <div v-for="article in otherNews" :key="article.id" class="mb-6 rounded-lg bg-white p-6 shadow-md">
                        <h3 class="mb-1 text-xl font-semibold text-gray-800">{{ article.title }}</h3>
                        <p class="mb-3 text-sm text-gray-500">
                            Posted: {{ new Date(article.published_at).toLocaleDateString('en-US', { dateStyle: 'long' }) }}
                        </p>
                        <p class="mb-3 text-gray-600">{{ article.excerpt }}</p>
                        <Link :href="route('public.news.show', { news: article.slug })" class="text-sm text-blue-600 hover:text-blue-800">
                            Read More →
                        </Link>
                    </div>

                    <div class="mt-8 flex justify-center">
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
                    <RightSideBar />

                    <div class="mt-8 rounded-lg bg-white p-4 shadow-lg">
                        <h3 class="mb-3 border-b pb-2 text-lg font-semibold">News Archive</h3>
                        <details v-for="(articles, monthYear) in archivedNews" :key="monthYear" class="mb-2">
                            <summary class="cursor-pointer font-medium text-gray-700 hover:text-blue-600">
                                {{ monthYear }} ({{ articles.length }})
                            </summary>
                            <ul class="mt-2 ml-4 list-disc space-y-1 text-sm">
                                <li v-for="article in articles" :key="article.id">
                                    <Link :href="route('public.news.show', { news: article.slug })" class="hover:underline">
                                        {{ article.title }}
                                    </Link>
                                </li>
                            </ul>
                        </details>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <AgencyFooter />
    <StandardFooter />
    <BackToTop />
</template>
