<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { computed, onMounted, onUnmounted, ref } from 'vue';

const isVisible = ref(false);
const rightsidebarVisible = ref(false);
const transparencyVisible = ref(false);
const registrationVisible = ref(false);
const safetysealVisible = ref(false);
const citizenVisible = ref(false);
const archivesVisible = ref(false);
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

const selectedArchiveMonth = ref('');
const navigateToArchive = () => {
    if (selectedArchiveMonth.value) {
        // Navigate to the selected archive month
        window.location.href = `/archives/${selectedArchiveMonth.value}`;
    }
};

const page = usePage();
const yearlyCounts = computed(() => page.props.yearlyCounts as Array<{ year: number; count: number }>);

const selectedYear = ref('');
const navigateToYear = () => {
    if (selectedYear.value) {
        window.location.href = `/Archives?year=${selectedYear.value}`;
    }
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
                if (target.classList.contains('header-section')) rightsidebarVisible.value = true;
                if (target.classList.contains('transparency-section')) transparencyVisible.value = true;
                if (target.classList.contains('registration-section')) registrationVisible.value = true;
                if (target.classList.contains('safetyseal-section')) safetysealVisible.value = true;
                if (target.classList.contains('citizen-section')) citizenVisible.value = true;
                if (target.classList.contains('archives-section')) archivesVisible.value = true;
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
    <!-- Right Sidebar -->
    <div
        class="w-full space-y-6"
        :class="['transform transition-all duration-800', transparencyVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0']"
    >
        <!-- Four Content Boxes Section -->
        <div class="flex flex-row flex-nowrap space-x-2 lg:flex-col lg:space-y-4 lg:space-x-0">
            <!-- Item Card Component -->
            <div
                class="transparency-section animate-section w-1/4 flex-shrink-0 lg:w-full lg:flex-shrink"
                :class="[
                    'transform transition-all delay-200 duration-800 hover:scale-105',
                    transparencyVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                ]"
            >
                <a href="/TransparencySeal" class="block w-full">
                    <img
                        src="/images/transparency-seal.png"
                        alt="Transparency Seal"
                        class="w-full object-cover drop-shadow-lg filter"
                    /><!--w-68 h-68-->
                </a>
            </div>
            <div
                class="citizen-section animate-section w-1/4 flex-shrink-0 lg:w-full lg:flex-shrink"
                :class="[
                    'transform transition-all delay-400 duration-800 hover:scale-105',
                    citizenVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                ]"
            >
                <a href="/CitizensCharter" class="block w-full">
                    <img
                        src="/images/citizens-charter.png"
                        alt="Citizen's Charter"
                        class="w-full object-cover drop-shadow-lg filter"
                        onerror="this.src='/images/placeholder-charter.jpg'"
                    />
                </a>
            </div>
            <div
                class="lg:flex-shrink** grid w-1/2 flex-shrink-0 grid-cols-2 gap-2 lg:w-full lg:grid-cols-2 lg:gap-0"
                :class="{ 'space-y-4': !citizenVisible && !transparencyVisible }"
            >
                <div
                    class="registration-section animate-section pl-5 lg:pl-5"
                    :class="[
                        'transform transition-all delay-600 duration-800 hover:scale-110',
                        registrationVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                    ]"
                >
                    <a href="/CertificateOfRegistration" class="block w-full">
                        <img
                            src="/images/certificate-registration.png"
                            alt="Certificate of Registration"
                            class="h-60 rounded-lg object-cover drop-shadow-lg filter"
                            onerror="this.src='/images/placeholder-certificate.jpg'"
                        />
                    </a>
                </div>

                <div
                    class="safetyseal-section animate-section"
                    :class="[
                        'transform transition-all delay-800 duration-800 hover:scale-110',
                        safetysealVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                    ]"
                >
                    <a href="/SafetySeal" class="block w-full">
                        <img
                            src="/images/Safety-seal.png"
                            alt="Safety Seal"
                            class="h-60 rounded-lg object-cover drop-shadow-lg filter"
                            onerror="this.src='/images/placeholder-safety.jpg'"
                        />
                    </a>
                </div>
            </div>
        </div>
        <!-- Archives Section -->
        <div
            class="archives-section animate-section rounded-lg bg-gradient-to-br from-gray-50 to-gray-100 p-6 shadow-lg"
            :class="['transform transition-all delay-1000 duration-800', archivesVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0']"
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

            <!-- <div class="mb-4">
                <label class="mb-2 block text-sm font-medium text-gray-700">Select Year</label>
                <select
                    v-model="selectedYear"
                    @change="navigateToYear"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-600 outline-none focus:ring-2 focus:ring-gray-500"
                >
                    <option value="">Choose a year...</option>
                    <option v-for="item in yearlyCounts" :key="item.year" :value="item.year">
                        {{ item.year }}
                    </option>
                </select>
            </div> -->

            <div class="rounded-lg bg-white p-4 shadow-sm">
                <div class="mb-2 flex items-center justify-between">
                    <h4 class="text-sm font-semibold text-gray-900">Total Archived Documents</h4>
                </div>
                <div class="space-y-2">
                    <div
                        v-for="item in Array.isArray(yearlyCounts) ? yearlyCounts.slice(0, 5) : []"
                        :key="item.year"
                        class="flex items-center justify-between text-xs"
                    >
                        <p class="text-gray-500">
                            {{ item.year }}
                        </p>
                        <!-- <a :href="`/Archives?year=${item.year}`" class="text-blue-600 hover:underline">
                            {{ item.year }}
                        </a> -->
                        <span class="text-gray-500">{{ item.count }} documents</span>
                    </div>
                </div>
            </div>

            <!-- <div class="mb-4">
                <label for="archive-month" class="mb-2 block text-sm font-medium text-gray-700">Select Month</label>
                <select
                    id="archive-month"
                    v-model="selectedArchiveMonth"
                    @change="navigateToArchive"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-600 focus:border-gray-500 focus:ring-2 focus:ring-gray-500 focus:outline-none"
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
            </div> -->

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
    </div>
</template>
