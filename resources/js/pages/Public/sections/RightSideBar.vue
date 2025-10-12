<script setup lang="ts">
import { onMounted, onUnmounted, ref } from 'vue';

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
        :class="['transform transition-all delay-1000 duration-800', transparencyVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0']"
    >
        <!-- Four Content Boxes Section -->
        <div class="space-y-4">
            <!-- Item Card Component -->
            <div
                class="transparency-section animate-section"
                :class="[
                    'transform transition-all delay-200 duration-800',
                    transparencyVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                ]"
            >
                <a href="/TransparencySeal" class="block w-full">
                    <img
                        src="/images/transparency-seal.jpg"
                        alt="Transparency Seal"
                        class="w-full rounded-lg object-cover shadow-md"
                        onerror="this.src='/images/placeholder-seal.jpg'"
                    />
                </a>
            </div>

            <div
                class="registration-section animate-section"
                :class="[
                    'transform transition-all delay-400 duration-800',
                    registrationVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                ]"
            >
                <a href="/CertificateOfRegistration" class="block w-full">
                    <img
                        src="/images/certificate-registration.jpg"
                        alt="Certificate of Registration"
                        class="w-full rounded-lg object-cover shadow-md"
                        onerror="this.src='/images/placeholder-certificate.jpg'"
                    />
                </a>
            </div>

            <div
                class="safetyseal-section animate-section"
                :class="[
                    'transform transition-all delay-600 duration-800',
                    safetysealVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                ]"
            >
                <a href="/SafetySeal" class="block w-full">
                    <img
                        src="/images/Safety-seal.png"
                        alt="Safety Seal"
                        class="w-full rounded-lg object-cover shadow-md"
                        onerror="this.src='/images/placeholder-safety.jpg'"
                    />
                </a>
            </div>

            <div
                class="citizen-section animate-section"
                :class="['transform transition-all delay-800 duration-800', citizenVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0']"
            >
                <a href="/CitizensCharter" class="block w-full">
                    <img
                        src="/images/citizens-charter.png"
                        alt="Citizen's Charter"
                        class="w-full rounded-lg object-cover shadow-md"
                        onerror="this.src='/images/placeholder-charter.jpg'"
                    />
                </a>
            </div>

            <!-- Archives Dropdown -->
            <div
                class="archives-section animate-section rounded-lg bg-gradient-to-br from-gray-50 to-gray-100 p-6 shadow-lg"
                :class="[
                    'transform transition-all delay-400 duration-800',
                    archivesVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                ]"
            >
                <div class="mb-4 flex items-center justify-between">
                    <a href="/Archives">
                        <h3 class="text-lg font-bold text-gray-900">Archives</h3>
                    </a>
                    <a href="/Archives">
                        <svg class="h-6 w-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"
                            ></path>
                        </svg>
                    </a>
                </div>

                <!-- Dropdown -->
                <div class="mb-4">
                    <label for="archive-month" class="mb-2 block text-sm font-medium text-gray-700">Select Year</label>
                    <select
                        id="archive-month"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-gray-500 focus:outline-none"
                    >
                        <option value="">Choose a year...</option>
                        <option value="2024">2024 (7)</option>
                        <option value="2023">2023 (4)</option>
                        <option value="2022">2022 (3)</option>
                        <option value="2021">2021 (3)</option>
                        <option value="2020">2020 (3)</option>
                        <option value="2019">2019 (3)</option>
                        <option value="2018">2018 (4)</option>
                    </select>
                </div>

                <!-- Recent Archives -->
                <div class="rounded-lg bg-white p-4 shadow-sm">
                    <div class="mb-2 flex items-center justify-between">
                        <h4 class="text-sm font-semibold text-gray-900">Recent Archives</h4>
                    </div>
                    <div class="space-y-2">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-gray-600">December 2024</span>
                            <span class="text-gray-500">15 documents</span>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-gray-600">November 2024</span>
                            <span class="text-gray-500">23 documents</span>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-gray-600">October 2024</span>
                            <span class="text-gray-500">18 documents</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
