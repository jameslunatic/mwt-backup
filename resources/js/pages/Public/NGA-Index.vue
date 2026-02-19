<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import AgencyFooter from './sections/AgencyFooter.vue';
import BackToTop from './sections/BackToTop.vue';
import MastHead from './sections/MastHead.vue';
import RightSideBar from './sections/RightSideBar.vue';
import StandardFooter from './sections/StandardFooter.vue';
import TopBar from './sections/TopBar.vue';

interface Page {
    id: number;
    logo: string;
    title: string;
    display_title: string;
    slug: string;
    tagline: string;
    published_at: string;
    status: string;
}

interface PaginatedResponse {
    data: Page[];
    links: any;
    meta: any;
}

const props = defineProps<{
    pages: PaginatedResponse;
    storageUrl: string;
    metaTitle: string;
    metaDescription: string;
}>();

const getLogoUrl = (logoPath: string) => {
    return props.storageUrl + logoPath;
};
</script>

<template>
    <TopBar />
    <MastHead />

    <div class="bg-gray-50 py-16">
        <div class="container mx-auto px-4">
            <div class="grid gap-8 lg:grid-cols-4">
                <div class="lg:col-span-3">
                    <!-- Navigation Bar for Online Services -->
                    <section class="bg-white py-12 shadow-inner">
                        <h1 class="mb-10 text-center text-4xl font-extrabold text-gray-800">National Government Agencies</h1>

                        <div class="mx-auto grid max-w-4xl grid-cols-1 gap-6 px-6 sm:grid-cols-2 lg:grid-cols-3">
                            <Link
                                v-for="page in pages.data"
                                :key="page.slug"
                                :href="route('public.page.show', { page: page.slug })"
                                class="group flex flex-col items-center rounded-xl bg-gray-100 p-6 text-center shadow-md transition-all duration-300 hover:bg-gray-200 hover:shadow-xl"
                            >
                                <img
                                    :src="getLogoUrl(page.logo)"
                                    :alt="`${page.title} Logo`"
                                    class="mb-4 h-10 w-10 object-contain transition group-hover:scale-110"
                                />
                                <h2 class="text-lg font-semibold text-gray-800">{{ page.display_title || page.title }}</h2>
                            </Link>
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
