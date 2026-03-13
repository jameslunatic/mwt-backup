<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { computed, onMounted, onUnmounted, ref } from 'vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import MastHead from './sections/MastHead.vue';
import RightSideBar from './sections/RightSideBar.vue';
import StandardFooter from './sections/StandardFooter.vue';
import TheMunicipalityNavBar from './sections/TheMunicipalityNavBar.vue';
import TopBar from './sections/TopBar.vue';

const page = usePage();
const siteSettings: SiteSettings = (page.props.settings as SiteSettings) || {
    site_title: '',
    site_description: '',
    mission: '',
    vision: '',
};

const municipality = computed(() => page.props.municipality || {});

interface SiteSettings {
    site_title: string;
    site_description: string;
    mission: string;
    vision: string;
}

// Animation state management
const isVisible = ref(false);
const missionVisible = ref(false);
const aboutVisible = ref(false);
const about2Visible = ref(false);
const galleryVisible = ref(false);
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
                if (target.classList.contains('mission-section')) missionVisible.value = true;
                if (target.classList.contains('about-section')) aboutVisible.value = true;
                if (target.classList.contains('about2-section')) about2Visible.value = true;
                if (target.classList.contains('gallery-section')) galleryVisible.value = true;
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

// Gallery items data - mapped from database
const galleryItems = computed(() => {
    if (!municipality.value || !municipality.value.municipality_gallery) {
        return [];
    }
    return municipality.value.municipality_gallery.map((item: any) => ({
        src: item.image,
        title: item.name,
        description: item.excerpt,
        category: item.category,
    }));
});
</script>

<template>
    <TopBar />
    <MastHead />
    <TheMunicipalityNavBar />

    <!-- Main Content Section -->
    <div class="bg-gradient-to-b from-gray-50 to-white py-16">
        <div class="container mx-auto px-4">
            <div class="grid gap-8 lg:grid-cols-4">
                <!-- Main Content (2 columns) -->
                <div class="lg:col-span-3">
                    <div class="rounded-lg bg-white px-8 shadow-lg">
                        <!-- Enhanced About Section -->
                        <div class="about-section animate-section">
                            <div
                                :class="[
                                    'transform transition-all duration-800',
                                    aboutVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                ]"
                            >
                                <div class="relative overflow-hidden rounded-3xl bg-white p-8 md:p-12">
                                    <div class="mb-12 text-center">
                                        <h2 class="mb-4 pt-6 text-4xl font-bold text-gray-900">About Our Municipality</h2>
                                        <div class="mx-auto mb-6 h-1 w-24 bg-gradient-to-r from-purple-500 to-pink-500"></div>
                                        <p class="mx-auto max-w-3xl text-xl text-gray-600">
                                            Discover the rich heritage and vibrant community that makes our municipality a special place to call home.
                                        </p>
                                    </div>

                                    <!-- Background decoration -->
                                    <div
                                        class="absolute top-0 right-0 -mt-32 -mr-32 h-64 w-64 rounded-full bg-gradient-to-bl from-purple-100 to-transparent opacity-50"
                                    ></div>
                                    <div
                                        class="absolute bottom-0 left-0 -mb-24 -ml-24 h-48 w-48 rounded-full bg-gradient-to-tr from-blue-100 to-transparent opacity-50"
                                    ></div>

                                    <div class="prose about2-section animate-section relative max-w-none">
                                        <div
                                            class="mb-8 grid items-center gap-8 md:grid-cols-2"
                                            :class="[
                                                'transform transition-all duration-800',
                                                about2Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                            ]"
                                        >
                                            <div>
                                                <template v-if="municipality?.description">
                                                    <p
                                                        v-for="(paragraph, index) in municipality.description
                                                            .split('\n')
                                                            .filter((p) => p.trim() !== '')"
                                                        :key="index"
                                                        class="mb-6 text-justify indent-8 leading-relaxed text-pretty text-gray-700"
                                                    >
                                                        {{ paragraph }}
                                                    </p>
                                                </template>
                                                <p v-else class="mb-6 text-justify leading-relaxed text-pretty text-gray-700"></p>
                                                <!-- <p class="mb-6 text-lg leading-relaxed text-gray-700">
                                                    {{
                                                        municipality.description ||
                                                        'The Municipality of Camarines Sur is a vibrant and progressive local government unit located in the heart of the Bicol Region. Our municipality is blessed with rich natural resources, a diverse cultural heritage, and a warm, hospitable community.'
                                                    }}
                                                </p>
                                                <p class="text-lg leading-relaxed text-gray-700" v-if="!municipality.description">
                                                    We are committed to fostering sustainable development while preserving our unique traditions and
                                                    cultural identity. Our local government works tirelessly to provide efficient public services,
                                                    promote economic growth, and ensure the well-being of all our constituents.
                                                </p> -->
                                            </div>
                                            <div class="relative">
                                                <div
                                                    class="aspect-w-4 aspect-h-3 overflow-hidden rounded-2xl shadow-xl"
                                                    :class="[
                                                        'transform transition-all delay-300 duration-800',
                                                        about2Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                                    ]"
                                                >
                                                    <img
                                                        :src="municipality.image || '/images/Munispyo2.jpg'"
                                                        alt="Municipality Overview"
                                                        class="h-full w-full transform object-cover transition-transform duration-700 hover:scale-110"
                                                    />
                                                    <!-- onerror="this.src='/images/placeholder-seal.jpg'" -->
                                                </div>
                                            </div>
                                        </div>

                                        <div
                                            class="rounded-2xl border border-blue-100 bg-gradient-to-r from-blue-50 to-purple-50 p-8"
                                            :class="[
                                                'transform transition-all delay-800 duration-800',
                                                about2Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                            ]"
                                        >
                                            <p class="text-center text-lg leading-relaxed text-gray-700 italic">
                                                "{{
                                                    municipality.motto ||
                                                    'Through collaborative governance and community participation, we strive to create a municipality that serves as a model of excellence in local governance and sustainable development.'
                                                }}"
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Enhanced Mission and Vision -->
                        <div class="mission-section animate-section pt-8">
                            <div class="mb-12 text-center">
                                <h2
                                    :class="[
                                        'mb-4 transform text-4xl font-bold text-gray-900 transition-all duration-800',
                                        missionVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                    ]"
                                >
                                    Our Foundation
                                </h2>
                                <div
                                    class="mx-auto mb-6 h-1 w-24 bg-gradient-to-r from-blue-500 to-green-500"
                                    :class="[
                                        'mb-4 transform text-4xl font-bold text-gray-900 transition-all duration-800',
                                        missionVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                    ]"
                                ></div>
                            </div>

                            <div class="grid gap-8 md:grid-cols-2">
                                <!-- Mission Card -->
                                <div
                                    :class="[
                                        'group relative transform overflow-hidden rounded-2xl transition-all delay-300 duration-700 hover:scale-105',
                                        missionVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                    ]"
                                >
                                    <div class="absolute inset-0 bg-gradient-to-br from-blue-500 to-blue-700 opacity-90"></div>
                                    <div class="absolute inset-0 bg-black opacity-0 transition-opacity duration-300 group-hover:opacity-10"></div>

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
                                            {{ siteSettings.mission }}
                                        </p>

                                        <!-- Decorative elements -->
                                        <div class="absolute top-4 right-4 h-20 w-20 rounded-full border border-white/20 opacity-50"></div>
                                        <div class="absolute bottom-4 left-4 h-16 w-16 rounded-full border border-white/20 opacity-30"></div>
                                    </div>
                                </div>

                                <!-- Vision Card -->
                                <div
                                    :class="[
                                        'group relative transform overflow-hidden rounded-2xl transition-all delay-500 duration-700 hover:scale-105',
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
                                            {{ siteSettings.vision }}
                                        </p>

                                        <!-- Decorative elements -->
                                        <div class="absolute top-4 right-4 h-20 w-20 rounded-full border border-white/20 opacity-50"></div>
                                        <div class="absolute bottom-4 left-4 h-16 w-16 rounded-full border border-white/20 opacity-30"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Enhanced Image Gallery -->
                        <div class="gallery-section animate-section py-8">
                            <div
                                :class="[
                                    'transform transition-all duration-800',
                                    galleryVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                ]"
                            >
                                <div class="mb-12 pt-12 text-center">
                                    <h2 class="mb-4 text-4xl font-bold text-gray-900">Municipality Gallery</h2>
                                    <div class="mx-auto mb-6 h-1 w-24 bg-gradient-to-r from-orange-500 to-red-500"></div>
                                    <p class="mx-auto max-w-2xl text-xl text-gray-600">
                                        Explore the beautiful landmarks and facilities that define our community
                                    </p>
                                </div>

                                <div class="grid gap-8 md:grid-cols-2">
                                    <div
                                        v-for="(item, index) in galleryItems"
                                        :key="index"
                                        :class="[
                                            'group relative transform overflow-hidden rounded-2xl shadow-xl transition-all duration-700 hover:scale-105 hover:-rotate-1',
                                            galleryVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                        ]"
                                        :style="{ transitionDelay: `${index * 200 + 600}ms` }"
                                    >
                                        <!-- Image Container -->
                                        <div class="aspect-w-16 aspect-h-12 relative overflow-hidden">
                                            <img
                                                :src="item.src"
                                                :alt="item.title"
                                                class="h-72 w-full object-cover transition-transform duration-700 group-hover:scale-110"
                                            />
                                            <!-- onerror="this.src='/images/placeholder-seal.jpg'" -->

                                            <!-- Gradient Overlay -->
                                            <div
                                                class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent opacity-60 transition-opacity duration-300 group-hover:opacity-80"
                                            ></div>

                                            <!-- Category Badge -->
                                            <div
                                                class="absolute top-4 left-4 rounded-full border border-white/30 bg-white/20 px-3 py-1 text-sm font-medium text-white backdrop-blur-sm"
                                            >
                                                {{ item.category }}
                                            </div>

                                            <!-- Content Overlay -->
                                            <div
                                                class="absolute right-0 bottom-0 left-0 translate-y-2 transform p-6 text-white transition-transform duration-300 group-hover:translate-y-0"
                                            >
                                                <h4 class="mb-2 text-xl font-bold transition-colors duration-300 group-hover:text-blue-200">
                                                    {{ item.title }}
                                                </h4>
                                                <p class="text-sm leading-relaxed text-gray-200 opacity-90">
                                                    {{ item.description }}
                                                </p>
                                            </div>

                                            <!-- Hover Effect Icon -->
                                            <div
                                                class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 scale-75 transform opacity-0 transition-all duration-300 group-hover:scale-100 group-hover:opacity-100"
                                            >
                                                <div
                                                    class="flex h-16 w-16 items-center justify-center rounded-full border border-white/30 bg-white/20 backdrop-blur-sm"
                                                >
                                                    <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                                            </div>
                                        </div>

                                        <!-- Decorative Elements -->
                                        <div
                                            class="absolute -top-2 -right-2 h-8 w-8 rounded-full bg-gradient-to-br from-blue-400 to-purple-500 opacity-0 blur-sm transition-opacity duration-300 group-hover:opacity-70"
                                        ></div>
                                        <div
                                            class="absolute -bottom-2 -left-2 h-6 w-6 rounded-full bg-gradient-to-br from-orange-400 to-red-500 opacity-0 blur-sm transition-opacity duration-300 group-hover:opacity-70"
                                        ></div>
                                    </div>
                                </div>

                                <!-- Gallery Stats -->
                                <div class="mt-12 grid grid-cols-2 gap-6 md:grid-cols-4">
                                    <div class="rounded-2xl bg-white p-6 text-center shadow-lg transition-shadow duration-300 hover:shadow-xl">
                                        <div class="mb-2 text-3xl font-bold text-blue-600">4</div>
                                        <div class="text-sm text-gray-600">Key Locations</div>
                                    </div>
                                    <div class="rounded-2xl bg-white p-6 text-center shadow-lg transition-shadow duration-300 hover:shadow-xl">
                                        <div class="mb-2 text-3xl font-bold text-green-600">15+</div>
                                        <div class="text-sm text-gray-600">Barangays</div>
                                    </div>
                                    <div class="rounded-2xl bg-white p-6 text-center shadow-lg transition-shadow duration-300 hover:shadow-xl">
                                        <div class="mb-2 text-3xl font-bold text-purple-600">50+</div>
                                        <div class="text-sm text-gray-600">Services</div>
                                    </div>
                                    <div class="rounded-2xl bg-white p-6 text-center shadow-lg transition-shadow duration-300 hover:shadow-xl">
                                        <div class="mb-2 text-3xl font-bold text-orange-600">24/7</div>
                                        <div class="text-sm text-gray-600">Support</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Enhanced Right Sidebar -->
                <div class="lg:col-span-1">
                    <div
                        :class="[
                            'sticky top-8 transform transition-all delay-700 duration-800',
                            isVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                        ]"
                    >
                        <RightSideBar />
                    </div>
                </div>
            </div>
        </div>
    </div>
    <AgencyFooter />
    <StandardFooter />

    <!-- Back to Top Button -->
    <transition name="fade">
        <button
            v-if="showBackToTop"
            @click="scrollToTop"
            class="fixed right-8 bottom-8 z-50 transform rounded-full bg-blue-600 p-3 text-white shadow-lg transition-transform hover:scale-110 hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none"
            aria-label="Go to top"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
            </svg>
        </button>
    </transition>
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
