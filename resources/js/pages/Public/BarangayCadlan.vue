<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { onMounted, onUnmounted, ref } from 'vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import BackToTop from './sections/BackToTop.vue';
import BarangayNavBar from './sections/BarangayNavBar.vue';
import MastHead from './sections/MastHead.vue';
import MunicipalityMap from './sections/MunicipalityMap.vue';
import RightSideBar from './sections/RightSideBar.vue';
import StandardFooter from './sections/StandardFooter.vue';
import TopBar from './sections/TopBar.vue';

// Animation state management
const isVisible = ref(false);
const headerVisible = ref(false);
const imageVisible = ref(false);
const BarangayTitleVisible = ref(false);
const SKTitleVisible = ref(false);
const KapVisible = ref(false);
const CouncilRow1Visible = ref(false);
const CouncilRow2Visible = ref(false);
const CouncilRow3Visible = ref(false);
const ChairmanVisible = ref(false);
const SKRow1Visible = ref(false);
const SKRow2Visible = ref(false);
const SKRow3Visible = ref(false);
const showBackToTop = ref(false);

const mobileMenuOpen = ref(false);
const toggleMobileMenu = () => {
    mobileMenuOpen.value = !mobileMenuOpen.value;
};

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
                if (target.classList.contains('image-section')) imageVisible.value = true;
                if (target.classList.contains('BarangayTitleVisible-section')) BarangayTitleVisible.value = true;
                if (target.classList.contains('SKtitle-section')) SKTitleVisible.value = true;
                if (target.classList.contains('Kap-section')) KapVisible.value = true;
                if (target.classList.contains('CouncilRow1Visible-section')) CouncilRow1Visible.value = true;
                if (target.classList.contains('CouncilRow2Visible-section')) CouncilRow2Visible.value = true;
                if (target.classList.contains('CouncilRow3Visible-section')) CouncilRow3Visible.value = true;
                if (target.classList.contains('Chairman-section')) ChairmanVisible.value = true;
                if (target.classList.contains('SKRow1Visible-section')) SKRow1Visible.value = true;
                if (target.classList.contains('SKRow2Visible-section')) SKRow2Visible.value = true;
                if (target.classList.contains('SKRow3Visible-section')) SKRow3Visible.value = true;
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
    <TopBar />
    <MastHead />

    <!-- Container -->
    <div class="flex min-h-screen flex-col bg-gray-50 lg:flex-row">
        <div
            class="header-section animate-section"
            :class="['transform transition-all duration-800', headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0']"
        >
            <BarangayNavBar />
        </div>

        <!-- Mobile Hamburger -->
        <div class="relative flex items-center bg-gray-100 px-4 py-3 text-black lg:hidden">
            <button @click="toggleMobileMenu" class="text-2xl focus:outline-none">
                <img class="h-8 w-8" src="/icons/menu.png" />
            </button>
        </div>

        <!-- Mobile Menu -->
        <transition name="slide-down">
            <div v-if="mobileMenuOpen" class="space-y-2 bg-gray-200 px-4 py-3 text-white lg:hidden">
                <!-- Barangay NavBar-->
                <div class="top-[45px] left-0 z-50 w-full bg-white shadow-lg">
                    <div class="p-6">
                        <h2 class="mb-6 text-xl font-bold text-gray-900">Barangays</h2>
                        <nav class="space-y-2">
                            <!-- Barangay Anayan -->
                            <Link
                                href="/BarangayAnayan"
                                class="block w-full rounded-r-lg border-blue-500 px-4 py-3 text-left text-gray-700 transition-colors hover:bg-gray-100 hover:text-gray-900"
                            >
                                <div class="flex items-center">
                                    <svg class="mr-3 h-5 w-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"
                                        ></path>
                                    </svg>
                                    <span class="font-medium">Barangay Anayan</span>
                                </div>
                            </Link>

                            <!-- Barangay Binanwaanan -->
                            <Link
                                href="/BarangayBinanwaanan"
                                class="block w-full rounded-r-lg border-l-4 border-blue-500 bg-blue-50 px-4 py-3 text-left text-gray-700 transition-colors hover:bg-blue-100 hover:text-blue-900"
                            >
                                <div class="flex items-center">
                                    <svg class="mr-3 h-5 w-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"
                                        ></path>
                                    </svg>
                                    <span class="font-medium">Barangay Binanwaanan</span>
                                </div>
                            </Link>

                            <!-- Barangay Binongbong -->
                            <Link
                                href="/BarangayBinongbong"
                                class="block w-full rounded-lg px-4 py-3 text-left text-gray-700 transition-colors hover:bg-gray-100 hover:text-gray-900"
                            >
                                <div class="flex items-center">
                                    <svg class="mr-3 h-5 w-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"
                                        ></path>
                                    </svg>
                                    <span class="font-medium">Barangay Binongbong</span>
                                </div>
                            </Link>

                            <!-- Barangay Cadlan -->
                            <Link
                                href="/BarangayCadlan"
                                class="block w-full rounded-lg px-4 py-3 text-left text-gray-700 transition-colors hover:bg-gray-100 hover:text-gray-900"
                            >
                                <div class="flex items-center">
                                    <svg class="mr-3 h-5 w-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"
                                        ></path>
                                    </svg>
                                    <span class="font-medium">Barangay Cadlan</span>
                                </div>
                            </Link>

                            <!-- Barangay Caroyroyan -->
                            <Link
                                href="/BarangayCaroyroyan"
                                class="block w-full rounded-lg px-4 py-3 text-left text-gray-700 transition-colors hover:bg-gray-100 hover:text-gray-900"
                            >
                                <div class="flex items-center">
                                    <svg class="mr-3 h-5 w-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"
                                        ></path>
                                    </svg>
                                    <span class="font-medium">Barangay Caroyroyan</span>
                                </div>
                            </Link>
                        </nav>
                    </div>
                </div>
            </div>
        </transition>

        <!-- Main Content Area -->
        <div class="w-full overflow-y-auto px-6 py-10 lg:w-3/5">
            <div class="rounded-lg bg-white p-6 shadow-lg">
                <div
                    class="header-section animate-section"
                    :class="[
                        'transform transition-all delay-200 duration-900',
                        headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                    ]"
                >
                    <h1
                        class="header-section animate-section mb-6 text-3xl font-bold text-gray-600"
                        :class="[
                            'transform transition-all delay-100 duration-800',
                            headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                        ]"
                    >
                        Barangay Cadlan
                    </h1>
                    <div class="mt-12">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6 flex items-center " >
                            Barangay Location
                        </h3>
                        <div class="w-full h-96 rounded-lg overflow-hidden shadow-lg">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3878.0033675401887!2d123.24651077586346!3d13.596606400866104!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33a18d664604b0e3%3A0x6719da339f2c5102!2sPROVINCIAL%20GOVERNOR&#39S%20OFFICE!5e0!3m2!1sen!2sph!4v1754372525686!5m2!1sen!2sph"
                                width="100%"
                                height="100%"
                                style="border:0;"
                                allowfullscreen="true"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>
                    </div>
                </div>

                <br />
                <div
                    class="header-section animate-section"
                    :class="[
                        'transform transition-all delay-400 duration-1100',
                        headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                    ]"
                >
                    <h2 class="text-gray-600">
                        The Location of Barangay Binanwaanan is right beside the San Pablo Church, main road of San Pedro Highway. This Barangay is
                        the 2nd largest barangay in terms of square kilometers estimated 1.4726 kilometers and 3rd in terms of Population.
                    </h2>
                    <br />
                    <h2>
                        Anayan is a semi-rural barangay strategically located along the Maharlika Highway, making it a vital gateway to Pili and the
                        wider province of Camarines Sur. Flanked by rice fields, coconut groves, and small commercial hubs, Anayan balances
                        agricultural charm with signs of gradual urban development. Daily life here is marked by community-oriented traditions: early
                        morning masses, bustling talipapa (small markets), and the sight of farmers tending to their fields as jeepneys and tricycles
                        navigate the road connecting Anayan to the heart of Pili.
                        <br />
                        <br />
                        At the center of Anayan’s life is its chapel and barangay hall, often serving as venues for meetings, fiestas, and civic
                        activities. Despite modernization, Anayan’s landscape still whispers stories of the past, seen in old family homes built of
                        wood and stone, and in the communal spaces where elders recount tales of yesteryears. Among the most enduring local stories
                        are those tied to Anayan’s name itself. It is said that the term “Anayan” is derived from a local Bicol word referring to a
                        place of convergence or meeting point—a fitting name, considering its location where travelers from different directions pause
                        and gather.
                    </h2>
                    <br />
                </div>
                <div
                    class="image-section animate-section flex justify-center pb-8"
                    :class="['transform transition-all duration-800', imageVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0']"
                >
                    <img src="/images/BarangayHall.jpg" alt="Health Services Enhancement" class="h-100 w-180 object-cover" />
                </div>

                <!-- Title of Barangay Officials -->

                <div
                    class="BarangayTitleVisible-section animate-section flex h-[55px] items-center justify-center rounded-md bg-gray-900 font-semibold tracking-wide text-white shadow-sm"
                    :class="['transform transition-all duration-800', BarangayTitleVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0']"
                >
                    Barangay Officials
                </div>

                <!-- Barangay Officials Section -->
                <div class="py-8">
                    <!-- Barangay Captain -->
                    <div class="BarangayTitleVisible-section animate-section mb-8 flex justify-center">
                        <div class="text-center">
                            <div class="mx-auto mb-4 flex h-60 w-60 items-center justify-center bg-gray-200 shadow-lg">
                                <img src="/images/mayor.jpg" alt="Agency Logo" class="h-60 w-60 object-cover" />
                            </div>
                            <h3 class="mb-2 text-lg font-bold text-gray-900">Barangay Captain Name</h3>
                            <p class="font-medium text-gray-600">Barangay Captain</p>
                        </div>
                    </div>

                    <!-- Barangay Councilors -->
                    <div
                        class="CoucilRow1Visible-section animate-section mx-auto grid max-w-4xl grid-cols-3 gap-6"
                        :class="[
                            'transform transition-all duration-800',
                            CouncilRow1Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                        ]"
                    >
                        <!-- Councilor 1 -->
                        <div class="text-center">
                            <div class="mx-auto mb-3 flex items-center justify-center">
                                <img src="/images/mayor.jpg" alt="Agency Logo" class="h-50 w-50 object-cover" />
                            </div>
                            <h4 class="mb-1 text-sm font-semibold text-gray-900">Councilor Name 1</h4>
                            <p class="text-xs text-gray-600">Barangay Councilor</p>
                        </div>

                        <!-- Councilor 2 -->
                        <div
                            class="CouncilRow1Visible-section animate-section text-center"
                            :class="[
                                'transform transition-all duration-800',
                                CouncilRow1Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                        >
                            <div class="mx-auto mb-3 flex items-center justify-center">
                                <img src="/images/mayor.jpg" alt="Agency Logo" class="h-50 w-50 object-cover" />
                            </div>
                            <h4 class="mb-1 text-sm font-semibold text-gray-900">Councilor Name 2</h4>
                            <p class="text-xs text-gray-600">Barangay Councilor</p>
                        </div>

                        <!-- Councilor 3 -->
                        <div
                            class="CouncilRow1Visible-section animate-section text-center"
                            :class="[
                                'transform transition-all duration-800',
                                CouncilRow1Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                        >
                            <div class="mx-auto mb-3 flex items-center justify-center">
                                <img src="/images/mayor.jpg" alt="Agency Logo" class="h-50 w-50 object-cover" />
                            </div>
                            <h4 class="mb-1 text-sm font-semibold text-gray-900">Councilor Name 3</h4>
                            <p class="text-xs text-gray-600">Barangay Councilor</p>
                        </div>

                        <!-- Councilor 4 -->
                        <div
                            class="CouncilRow2Visible-section animate-section text-center"
                            :class="[
                                'transform transition-all duration-800',
                                CouncilRow2Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                        >
                            <div class="mx-auto mb-3 flex items-center justify-center">
                                <img src="/images/mayor.jpg" alt="Agency Logo" class="h-50 w-50 object-cover" />
                            </div>
                            <h4 class="mb-1 text-sm font-semibold text-gray-900">Councilor Name 4</h4>
                            <p class="text-xs text-gray-600">Barangay Councilor</p>
                        </div>

                        <!-- Councilor 5 -->
                        <div
                            class="CouncilRow2Visible-section animate-section text-center"
                            :class="[
                                'transform transition-all duration-800',
                                CouncilRow2Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                        >
                            <div class="mx-auto mb-3 flex items-center justify-center">
                                <img src="/images/mayor.jpg" alt="Agency Logo" class="h-50 w-50 object-cover" />
                            </div>
                            <h4 class="mb-1 text-sm font-semibold text-gray-900">Councilor Name 5</h4>
                            <p class="text-xs text-gray-600">Barangay Councilor</p>
                        </div>

                        <!-- Councilor 6 -->
                        <div
                            class="CouncilRow2Visible-section animate-section text-center"
                            :class="[
                                'transform transition-all duration-800',
                                CouncilRow2Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                        >
                            <div class="mx-auto mb-3 flex items-center justify-center">
                                <img src="/images/mayor.jpg" alt="Agency Logo" class="h-50 w-50 object-cover" />
                            </div>
                            <h4 class="mb-1 text-sm font-semibold text-gray-900">Councilor Name 6</h4>
                            <p class="text-xs text-gray-600">Barangay Councilor</p>
                        </div>

                        <!-- Councilor 7 -->
                        <div
                            class="CouncilRow3Visible-section animate-section text-center"
                            :class="[
                                'transform transition-all duration-800',
                                CouncilRow3Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                        >
                            <div class="mx-auto mb-3 flex items-center justify-center">
                                <img src="/images/mayor.jpg" alt="Agency Logo" class="h-50 w-50 object-cover" />
                            </div>
                            <h4 class="mb-1 text-sm font-semibold text-gray-900">Councilor Name 7</h4>
                            <p class="text-xs text-gray-600">Barangay Councilor</p>
                        </div>

                        <!-- Councilor 8 -->
                        <div
                            class="CouncilRow3Visible-section animate-section text-center"
                            :class="[
                                'transform transition-all duration-800',
                                CouncilRow3Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                        >
                            <div class="mx-auto mb-3 flex items-center justify-center">
                                <img src="/images/mayor.jpg" alt="Agency Logo" class="h-50 w-50 object-cover" />
                            </div>
                            <h4 class="mb-1 text-sm font-semibold text-gray-900">Councilor Name 8</h4>
                            <p class="text-xs text-gray-600">Barangay Councilor</p>
                        </div>

                        <!-- Councilor 9 -->
                        <div
                            class="CouncilRow3Visible-section animate-section text-center"
                            :class="[
                                'transform transition-all duration-800',
                                CouncilRow3Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                        >
                            <div class="mx-auto mb-3 flex items-center justify-center">
                                <img src="/images/mayor.jpg" alt="Agency Logo" class="h-50 w-50 object-cover" />
                            </div>
                            <h4 class="mb-1 text-sm font-semibold text-gray-900">Councilor Name 9</h4>
                            <p class="text-xs text-gray-600">Barangay Councilor</p>
                        </div>
                    </div>
                </div>

                <!-- Title of SK Officials -->
                <div
                    class="BarangayTitleVisible-section animate-section flex h-[55px] items-center justify-center rounded-md bg-gray-900 font-semibold tracking-wide text-white shadow-sm"
                    :class="['transform transition-all duration-800', BarangayTitleVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0']"
                >
                    Sangguniang Kabataan Officials
                </div>

                <!-- Sangguniang Kabataan Officials Section -->
                <div class="py-8">
                    <!-- Sk Chairman) -->
                    <div
                        class="BarangayVisible-section animate-section mb-8 flex justify-center"
                        :class="[
                            'transform transition-all duration-800',
                            BarangayTitleVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                        ]"
                    >
                        <div class="text-center">
                            <div class="mx-auto mb-4 flex h-60 w-60 items-center justify-center bg-gray-200 shadow-lg">
                                <img src="/images/mayor.jpg" alt="Agency Logo" class="h-60 w-60 object-cover" />
                            </div>
                            <h3 class="mb-2 text-lg font-bold text-gray-900">Sangguniang Kabataan Chairman Name</h3>
                            <p class="font-medium text-gray-600">Sangguniang Kabataan Chairman</p>
                        </div>
                    </div>

                    <!-- Barangay Councilors -->
                    <div class="mx-auto grid max-w-4xl grid-cols-3 gap-6">
                        <!-- Councilor 1 -->
                        <div
                            class="SKRow1Visible-section animate-section text-center"
                            :class="[
                                'transform transition-all duration-800',
                                SKRow1Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                        >
                            <div class="mx-auto mb-3 flex items-center justify-center">
                                <img src="/images/mayor.jpg" alt="Agency Logo" class="h-50 w-50 object-cover" />
                            </div>
                            <h4 class="mb-1 text-sm font-semibold text-gray-900">SK Councilor Name 1</h4>
                            <p class="text-xs text-gray-600">SK Councilor</p>
                        </div>

                        <!-- Councilor 2 -->
                        <div
                            class="SKRow1Visible-section animate-section text-center"
                            :class="[
                                'transform transition-all duration-800',
                                SKRow1Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                        >
                            <div class="mx-auto mb-3 flex items-center justify-center">
                                <img src="/images/mayor.jpg" alt="Agency Logo" class="h-50 w-50 object-cover" />
                            </div>
                            <h4 class="mb-1 text-sm font-semibold text-gray-900">SK Councilor Name 1</h4>
                            <p class="text-xs text-gray-600">SK Councilor</p>
                        </div>

                        <!-- Councilor 3 -->
                        <div
                            class="SKRow1Visible-section animate-section text-center"
                            :class="[
                                'transform transition-all duration-800',
                                SKRow1Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                        >
                            <div class="mx-auto mb-3 flex items-center justify-center">
                                <img src="/images/mayor.jpg" alt="Agency Logo" class="h-50 w-50 object-cover" />
                            </div>
                            <h4 class="mb-1 text-sm font-semibold text-gray-900">SK Councilor Name 1</h4>
                            <p class="text-xs text-gray-600">SK Councilor</p>
                        </div>

                        <!-- Councilor 4 -->
                        <div
                            class="SKRow2Visible-section animate-section text-center"
                            :class="[
                                'transform transition-all duration-800',
                                SKRow2Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                        >
                            <div class="mx-auto mb-3 flex items-center justify-center">
                                <img src="/images/mayor.jpg" alt="Agency Logo" class="h-50 w-50 object-cover" />
                            </div>
                            <h4 class="mb-1 text-sm font-semibold text-gray-900">SK Councilor Name 1</h4>
                            <p class="text-xs text-gray-600">SK Councilor</p>
                        </div>

                        <!-- Councilor 5 -->
                        <div
                            class="SKRow2Visible-section animate-section text-center"
                            :class="[
                                'transform transition-all duration-800',
                                SKRow2Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                        >
                            <div class="mx-auto mb-3 flex items-center justify-center">
                                <img src="/images/mayor.jpg" alt="Agency Logo" class="h-50 w-50 object-cover" />
                            </div>
                            <h4 class="mb-1 text-sm font-semibold text-gray-900">SK Councilor Name 1</h4>
                            <p class="text-xs text-gray-600">SK Councilor</p>
                        </div>

                        <!-- Councilor 6 -->
                        <div
                            class="SKRow2Visible-section animate-section text-center"
                            :class="[
                                'transform transition-all duration-800',
                                SKRow2Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                        >
                            <div class="mx-auto mb-3 flex items-center justify-center">
                                <img src="/images/mayor.jpg" alt="Agency Logo" class="h-50 w-50 object-cover" />
                            </div>
                            <h4 class="mb-1 text-sm font-semibold text-gray-900">SK Councilor Name 1</h4>
                            <p class="text-xs text-gray-600">SK Councilor</p>
                        </div>

                        <!-- Councilor 7 -->
                        <div
                            class="SKRow3Visible-section animate-section text-center"
                            :class="[
                                'transform transition-all duration-800',
                                SKRow3Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                        >
                            <div class="mx-auto mb-3 flex items-center justify-center">
                                <img src="/images/mayor.jpg" alt="Agency Logo" class="h-50 w-50 object-cover" />
                            </div>
                            <h4 class="mb-1 text-sm font-semibold text-gray-900">SK Councilor Name 1</h4>
                            <p class="text-xs text-gray-600">SK Secretary</p>
                        </div>

                        <!-- Councilor 8 -->
                        <div
                            class="SKRow3Visible-section animate-section text-center"
                            :class="[
                                'transform transition-all duration-800',
                                SKRow3Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                        >
                            <div class="mx-auto mb-3 flex items-center justify-center">
                                <img src="/images/mayor.jpg" alt="Agency Logo" class="h-50 w-50 object-cover" />
                            </div>
                            <h4 class="mb-1 text-sm font-semibold text-gray-900">SK Councilor Name 1</h4>
                            <p class="text-xs text-gray-600">SK Councilor</p>
                        </div>

                        <!-- Councilor 9 -->
                        <div
                            class="SKRow3Visible-section animate-section text-center"
                            :class="[
                                'transform transition-all duration-800',
                                SKRow3Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                        >
                            <div class="mx-auto mb-3 flex items-center justify-center">
                                <img src="/images/mayor.jpg" alt="Agency Logo" class="h-50 w-50 object-cover" />
                            </div>
                            <h4 class="mb-1 text-sm font-semibold text-gray-900">SK Councilor Name 1</h4>
                            <p class="text-xs text-gray-600">SK Treasurer</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Sidebar -->
        <div
            class="header-section animate-section hidden w-1/5 border-l border-gray-200 bg-white lg:block"
            :class="['transform transition-all delay-300 duration-1000', headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0']"
        >
            <RightSideBar />
        </div>
    </div>

    <AgencyFooter />
    <StandardFooter />
    <BackToTop />
</template>

<style>
.slide-down-enter-active,
.slide-down-leave-active {
    transition: all 0.3s ease;
}
.slide-down-enter-from,
.slide-down-leave-to {
    opacity: 0;
    transform: translateY(-10px);
}
</style>
