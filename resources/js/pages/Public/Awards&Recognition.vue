<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref } from 'vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import BackToTop from './sections/BackToTop.vue';
import MastHead from './sections/MastHead.vue';
import RightSideBar from './sections/RightSideBar.vue';
import StandardFooter from './sections/StandardFooter.vue';
import TopBar from './sections/TopBar.vue';

const isVisible = ref(false);
const headerVisible = ref(false);
const contentVisible = ref(false);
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

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                const target = entry.target as HTMLElement;
                if (target.classList.contains('header-section')) headerVisible.value = true;
                if (target.classList.contains('content-section')) contentVisible.value = true;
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

// Type definitions
interface Award {
    id: number;
    title: string;
    recipient: string;
    category: string;
    date_awarded: string;
    description: string;
    image_path: string;
    created_at: string;
}

interface AwardsByYear {
    [year: string]: Award[];
}

const props = defineProps<{
    awardsByYear: AwardsByYear;
}>();

const awardsData = computed(() => props.awardsByYear || {});

// Reactive data for awards by year
const allYears = computed(() =>
    Object.keys(awardsData.value)
        .map(Number)
        .sort((a, b) => b - a),
);
const selectedYear = ref(allYears.value[0] || 0);
//const awardsData = ref<AwardsByYear>({});

const years = [2025, 2024, 2023, 2022, 2021, 2020, 2019, 2018];

const toggleYear = (year: number) => {
    selectedYear.value = selectedYear.value === year ? 0 : year;
};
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
                <div class="flex-1">
                    <!-- Page Header -->
                    <div class="mb-12 text-center">
                        <h1
                            class="header-section animate-section mb-4 text-4xl font-bold text-gray-900"
                            :class="[
                                'transform transition-all delay-300 duration-800',
                                headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                        >
                            Awards & Recognition
                        </h1>
                        <p
                            class="mx-auto max-w-3xl text-xl text-gray-800"
                            :class="[
                                'transform transition-all delay-500 duration-800',
                                headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                        >
                            Celebrating the achievements and excellence of our municipality through various recognitions and awards received over the
                            years.
                        </p>
                    </div>

                    <!-- Yearly Awards Section -->
                    <div class="space-y-6">
                        <div v-for="year in allYears" :key="year" class="overflow-hidden rounded-lg bg-white shadow-lg">
                            <!-- Year Header (Clickable) -->
                            <button
                                @click="toggleYear(year)"
                                class="flex w-full items-center justify-between bg-gradient-to-r from-blue-700 to-blue-600 px-6 py-4 text-white transition-all duration-200 hover:from-blue-700 hover:to-blue-800"
                            >
                                <div class="flex items-center">
                                    <svg class="mr-3 h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                                        ></path>
                                    </svg>
                                    <span class="header-section animate-section text-xl font-bold">{{ year }} Awards & Recognition</span>
                                </div>
                                <svg
                                    class="h-5 w-5 transition-transform duration-200"
                                    :class="{ 'rotate-180': selectedYear === year }"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <!-- Awards Content (Collapsible) -->
                            <div v-show="selectedYear === year" class="border-t border-gray-200">
                                <div class="p-6">
                                    <div v-if="awardsData[year] && awardsData[year].length > 0" class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                                        <div
                                            v-for="(award, index) in awardsData[year]"
                                            :key="index"
                                            class="rounded-lg bg-gray-50 p-6 transition-shadow duration-200 hover:shadow-md"
                                        >
                                            <!-- Award Image -->
                                            <div class="mb-4 flex h-48 w-full items-center justify-center rounded-lg bg-gray-200">
                                                <div class="text-center">
                                                    <svg
                                                        class="mx-auto mb-2 h-12 w-12 text-gray-400"
                                                        fill="none"
                                                        stroke="currentColor"
                                                        viewBox="0 0 24 24"
                                                    >
                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"
                                                        ></path>
                                                    </svg>
                                                    <span class="text-sm text-gray-500">Award Image</span>
                                                </div>
                                            </div>

                                            <!-- Award Details -->
                                            <div class="space-y-3">
                                                <div class="flex items-center justify-between">
                                                    <span
                                                        class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800"
                                                    >
                                                        {{ award.category }}
                                                    </span>
                                                    <span class="text-sm text-gray-500">{{
                                                        new Date(award.date_awarded).toLocaleDateString('en-US', {
                                                            year: 'numeric',
                                                            month: 'long',
                                                            day: 'numeric',
                                                        })
                                                    }}</span>
                                                </div>

                                                <h3 class="text-lg leading-tight font-semibold text-gray-900">
                                                    {{ award.title }}
                                                </h3>

                                                <p class="text-sm leading-relaxed text-gray-600">
                                                    {{ award.description }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <div v-else class="py-8 text-center">
                                        <svg class="mx-auto mb-4 h-16 w-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                            ></path>
                                        </svg>
                                        <p class="text-gray-500">No awards recorded for {{ year }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div v-if="allYears.length === 0" class="rounded-lg bg-white py-12 text-center shadow-lg">
                            <svg class="mx-auto mb-4 h-16 w-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                ></path>
                            </svg>
                            <p class="text-lg text-gray-700">No awards have been recorded yet.</p>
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
