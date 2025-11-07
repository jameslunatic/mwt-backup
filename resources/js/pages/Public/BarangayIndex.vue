<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import BackToTop from './sections/BackToTop.vue';
import MastHead from './sections/MastHead.vue';
import RightSideBar from './sections/RightSideBar.vue';
import StandardFooter from './sections/StandardFooter.vue';
import TopBar from './sections/TopBar.vue';

// Define the structure of the data you are passing from the controller
interface Barangay {
    name: string;
    slug: string;
}

// Define props to receive the data
const props = defineProps<{
    barangays: Barangay[];
    // Include other props like siteSettings if you use them here
}>();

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
                    <section class="bg-white py-12 shadow-inner">
                        <h1 class="mb-10 text-center text-4xl font-extrabold text-gray-800">Barangays</h1>

                        <div
                            v-if="props.barangays && props.barangays.length > 0"
                            :class="[
                                'mx-auto grid max-w-4xl grid-cols-1 gap-6 px-6 sm:grid-cols-2 lg:grid-cols-3', // Keep existing grid classes
                                'transform transition-all delay-100 duration-800', // Delay for stagger effect
                                gridVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                        >
                            <Link
                                v-for="barangay in props.barangays"
                                :key="barangay.slug"
                                :href="route('public.barangay.show', { slug: barangay.slug })"
                                class="group flex flex-col items-center rounded-xl bg-gray-100 p-6 text-center shadow-md transition-all duration-300 hover:bg-gray-200 hover:shadow-xl"
                            >
                                <img
                                    src="/icons/capitol.png"
                                    :alt="`${barangay.name} Icon`"
                                    class="mb-4 h-10 w-10 transition group-hover:scale-110"
                                />
                                <h2 class="text-lg font-semibold text-gray-800">Barangay {{ barangay.name }}</h2>
                            </Link>
                        </div>
                        <div v-else class="mx-auto max-w-4xl px-6 py-12 text-center text-gray-500">
                            <p class="text-xl font-medium">No barangays are currently listed or available for viewing.</p>
                            <p class="text-sm">Please check back later or contact the administrator if you believe this is an error.</p>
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
