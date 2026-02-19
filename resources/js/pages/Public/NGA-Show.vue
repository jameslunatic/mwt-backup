<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref } from 'vue';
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
    description: string;
    mission: string;
    vision: string;
    services_offered?: Array<{
        icon?: string;
        service_name?: string;
        description?: string;
    }>;
    organization?: Array<{
        name?: string;
        position?: string;
    }>;
    published_at?: string;
    status: string;
}

const props = defineProps<{
    page: Page;
    storageUrl: string;
    metaTitle: string;
    metaDescription: string;
}>();

const isVisible = ref(false);
const headerVisible = ref(false);
const missionVisible = ref(false);
const visionVisible = ref(false);
const servicesVisible = ref(false);
const chartVisible = ref(false);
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

onMounted(() => {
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
                if (target.classList.contains('mission-section')) missionVisible.value = true;
                if (target.classList.contains('vision-section')) visionVisible.value = true;
                if (target.classList.contains('services-section')) servicesVisible.value = true;
                if (target.classList.contains('chart-section')) chartVisible.value = true;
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

const logoUrl = computed(() => {
    return props.storageUrl + props.page.logo;
});
</script>

<template>
    <TopBar />
    <MastHead />

    <!-- Main Content with Sidebar Layout -->
    <div class="min-h-screen bg-gray-50 py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <!-- Two Column Layout -->
            <div class="flex flex-col gap-8 lg:flex-row">
                <!-- Main Content Area -->
                <div class="mb-8 flex-1 rounded-lg bg-white p-8 shadow-lg">
                    <!-- Page Header -->
                    <div class="header-section animate-section mb-12 text-center">
                        <img
                            :src="logoUrl"
                            :alt="`${page.title} Logo`"
                            class="mx-auto mb-4 h-46 w-46 object-cover"
                            :class="[
                                'transform transition-all delay-200 duration-800',
                                headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                        />
                        <h1
                            class="mb-4 text-4xl font-bold text-gray-900"
                            :class="[
                                'transform transition-all delay-400 duration-800',
                                headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                        >
                            {{ page.title }}
                        </h1>
                        <p
                            class="mx-auto max-w-3xl text-xl text-gray-600"
                            :class="[
                                'transform transition-all delay-600 duration-800',
                                headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                        >
                            {{ page.tagline }}
                        </p>
                    </div>

                    <!-- Description Section -->
                    <div class="header-section animate-section mb-8 rounded-lg bg-white p-8 shadow-lg">
                        <h2
                            class="mb-6 flex items-center text-2xl font-bold text-gray-900"
                            :class="[
                                'transform transition-all delay-400 duration-800',
                                headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                        >
                            About {{ page.title }}
                        </h2>
                        <div
                            class="prose max-w-none leading-relaxed text-gray-700"
                            :class="[
                                'transform transition-all delay-600 duration-800',
                                headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                            v-html="page.description"
                        ></div>
                    </div>

                    <!-- Mission and Vision Section -->
                    <div class="mb-8 rounded-lg bg-white p-8 shadow-lg">
                        <h2
                            class="mission-section animate-section mb-6 flex items-center text-2xl font-bold text-gray-900"
                            :class="[
                                'transform transition-all delay-200 duration-800',
                                missionVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                        >
                            Mission and Vision
                        </h2>
                        <div class="grid gap-8 md:grid-cols-2">
                            <div
                                class="rounded-lg bg-blue-50 p-6"
                                :class="[
                                    'mission-section animate-section transform transition-all delay-400 duration-800',
                                    missionVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                ]"
                            >
                                <h3 class="mb-4 text-xl font-bold text-blue-900">Mission</h3>
                                <p class="leading-relaxed text-blue-800" v-html="page.mission"></p>
                            </div>
                            <div
                                class="vision-section animate-section rounded-lg bg-green-50 p-6"
                                :class="[
                                    'transform transition-all delay-600 duration-800',
                                    visionVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                ]"
                            >
                                <h3 class="mb-4 text-xl font-bold text-green-900">Vision</h3>
                                <p class="leading-relaxed text-green-800" v-html="page.vision"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Services Section -->
                    <div
                        v-if="page.services_offered && page.services_offered.length > 0"
                        class="services-section animate-section mb-8 rounded-lg bg-white p-8 shadow-lg"
                    >
                        <h2
                            class="mb-6 flex items-center text-2xl font-bold text-gray-900"
                            :class="[
                                'transform transition-all delay-200 duration-800',
                                servicesVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                        >
                            Services Offered
                        </h2>

                        <div class="space-y-4">
                            <!-- Service Box -->
                            <div
                                v-for="(service, index) in page.services_offered"
                                :key="index"
                                class="flex items-start rounded-lg bg-gray-50 p-4 transition hover:shadow-md"
                                :class="[
                                    'transform transition-all duration-800',
                                    { 'delay-400': index === 0 },
                                    { 'delay-600': index === 1 },
                                    { 'delay-800': index === 2 },
                                    { 'delay-1000': index === 3 },
                                    { 'delay-1200': index === 4 },
                                    { 'delay-1400': index === 5 },
                                    servicesVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                ]"
                            >
                                <div class="mr-4 flex h-12 w-12 items-center justify-center rounded-lg bg-gray-100">
                                    <img
                                        v-if="service.icon"
                                        :src="service.icon"
                                        :alt="service.service_name || 'Service icon'"
                                        class="h-6 w-6 object-contain"
                                    />
                                    <svg v-else class="h-6 w-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                        ></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="mb-1 text-lg font-semibold text-gray-900">{{ service.service_name }}</h3>
                                    <p class="text-sm text-black">{{ service.description }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Organizational Chart Box -->
                    <div
                        v-if="page.organization && page.organization.length > 0"
                        class="chart-section animate-section mb-6 rounded-lg bg-white p-6 shadow-lg"
                        :class="[
                            'transform transition-all delay-400 duration-800',
                            chartVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                        ]"
                    >
                        <!-- Title -->
                        <h2 class="mb-4 text-center text-2xl font-bold text-gray-900">Organizational Chart</h2>

                        <div class="overflow-x-auto">
                            <table class="min-w-full border border-gray-300">
                                <thead>
                                    <tr class="bg-gray-700 text-white">
                                        <th class="w-1/3 px-4 py-3 text-left">Name</th>
                                        <th class="w-3/4 border-l border-gray-300 px-4 py-3 text-left">Position</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(official, index) in page.organization" :key="index" class="border-t border-gray-300">
                                        <td
                                            :class="[
                                                'px-4 py-2 text-xs font-semibold text-gray-600',
                                                index % 2 === 0 ? 'bg-gray-200' : 'bg-gray-100',
                                            ]"
                                        >
                                            {{ official.name }}
                                        </td>
                                        <td
                                            :class="[
                                                'border-l border-gray-300 px-4 py-2 text-xs text-gray-600',
                                                index % 2 === 0 ? 'bg-gray-200' : 'bg-gray-100',
                                            ]"
                                        >
                                            {{ official.position }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Right Sidebar -->
                <div class="flex-shrink-0 lg:w-80">
                    <RightSideBar />
                </div>
            </div>
        </div>
    </div>

    <AgencyFooter />
    <StandardFooter />
    <BackToTop />
</template>
