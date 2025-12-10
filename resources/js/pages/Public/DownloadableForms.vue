<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import BackToTop from './sections/BackToTop.vue';
import MastHead from './sections/MastHead.vue';
import RightSideBar from './sections/RightSideBar.vue';
import StandardFooter from './sections/StandardFooter.vue';
import TopBar from './sections/TopBar.vue';

const props = defineProps<{
    downloads: {
        data: Array<{
            title: string;
            slug: string;
            excerpt: string;
            icon_path: string;
        }>;
        links: Array<{
            url: string | null;
            label: string;
            active: boolean;
        }>;
        last_page: number;
        metaTitle: string;
    };
}>();

const getIconUrl = (path: string | null) => {
    return path || '/icons/default-download.png';
};

const mainContentVisible = ref(false); // For the main section
const gridVisible = ref(false); // For the grid of links

onMounted(() => {
    // Stagger the animation: Main content first, then the grid
    setTimeout(() => (mainContentVisible.value = true), 0);
    setTimeout(() => (gridVisible.value = true), 100);
});
</script>

<template>
    <TopBar />
    <MastHead />

    <div class="bg-gray-50 py-16">
        <div class="container mx-auto px-4">
            <div class="grid gap-8 lg:grid-cols-4">
                <div
                    :class="[
                        'transform transition-all duration-800 lg:col-span-3', // Apply animation classes here
                        mainContentVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                    ]"
                >
                    <!-- Navigation Bar for Downloadable Forms -->
                    <section class="bg-white py-12 shadow-inner">
                        <h1 class="mb-10 text-center text-4xl font-extrabold text-gray-800">Select a Form to Download</h1>

                        <div
                            v-if="props.downloads"
                            :class="[
                                'mx-auto grid max-w-4xl grid-cols-1 gap-6 px-6 sm:grid-cols-2 lg:grid-cols-3', // Keep existing grid classes
                                'transform transition-all delay-100 duration-800', // Delay for stagger effect
                                gridVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                        >
                            <Link
                                v-for="download in props.downloads.data"
                                :key="download.slug"
                                :href="route('public.downloadableforms.show', download.slug)"
                                class="group flex flex-col items-center rounded-xl p-6 text-center shadow-md transition-all duration-300 hover:bg-gray-50 hover:shadow-xl"
                            >
                                <img
                                    :src="getIconUrl(download.icon_path)"
                                    :alt="`${download.title} Icon`"
                                    class="mb-4 h-10 w-10 transition group-hover:scale-110"
                                />

                                <h2 class="mb-2 text-lg font-semibold text-gray-800">{{ download.title }}</h2>

                                <p v-if="download.excerpt" class="text-sm text-gray-600">{{ download.excerpt }}</p>
                            </Link>
                        </div>
                        <div v-else class="mx-auto max-w-4xl px-6 py-12 text-center text-gray-500">
                            <p class="text-xl font-medium">No forms are currently listed or available for viewing.</p>
                            <p class="text-sm">Please check back later or contact the administrator if you believe this is an error.</p>
                        </div>

                        <div class="mx-auto mt-10 max-w-4xl px-6">
                            <div v-if="props.downloads.last_page > 1" class="flex justify-center">
                                <nav class="flex items-center space-x-1">
                                    <Link
                                        v-for="link in props.downloads.links"
                                        :key="link.label"
                                        :href="link.url || '#'"
                                        class="rounded-md px-3 py-1 text-sm"
                                        :class="{
                                            'bg-blue-500 text-white': link.active,
                                            'bg-gray-200 text-gray-700 hover:bg-gray-300': !link.active,
                                        }"
                                        v-html="link.label"
                                    ></Link>
                                </nav>
                            </div>
                        </div>
                    </section>
                </div>
                <RightSideBar />
            </div>
        </div>
    </div>

    <AgencyFooter />
    <StandardFooter />
    <BackToTop />
</template>
